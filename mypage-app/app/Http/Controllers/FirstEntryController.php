<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\RakutenSmsService;


class FirstEntryController extends Controller
{
    protected $smsService;

    public function __construct(RakutenSmsService $smsService)
    {
        $this->smsService = $smsService;
    }
    public function show(int $step, Request $request)
    {
        abort_unless($step >= 1 && $step <= 17, 404);

        $currentStep = (int) $request->session()->get('first_entry.current_step', 1);

        // 未到達のSTEPには入れない
        if ($step > $currentStep) {
            return redirect()->route('first-entry.show', ['step' => $currentStep]);
        }

        // 念のため、STEP3以降はSMS認証済みでないと入れない
        if ($step >= 3 && !$request->session()->get('first_entry.sms_verified', false)) {
            return redirect()
                ->route('first-entry.show', ['step' => 2])
                ->withErrors([
                    'sms_code' => 'SMS認証を完了してください。',
                ]);
        }

        return view("first-entry.step{$step}", [
            'step' => $step,
        ]);
    }

    public function store(Request $request, int $step)
    {
        abort_unless($step >= 1 && $step <= 17, 404);

        $currentStep = (int) $request->session()->get('first_entry.current_step', 1);

        // 未到達のSTEPへのPOSTは受け付けない
        if ($step > $currentStep) {
            return redirect()->route('first-entry.show', ['step' => $currentStep]);
        }

        // dd(session('first_entry'));

        switch ($step) {
            case 1:
                $validated = $request->validate([
                    'tel' => ['required', 'regex:/^[0-9]{10,11}$/'],
                ], [
                    'tel.required' => '携帯電話番号を入力してください。',
                    'tel.regex' => '携帯電話番号はハイフンなしの10桁または11桁で入力してください。',
                ]);

                $formattedTel = '81' . ltrim($validated['tel'], '0');

                // 楽天API呼び出し
                $result = $this->smsService->sendPin($formattedTel);

                // 【重要】ログ出力：これで storage/logs/laravel.log に中身が出ます
                \Log::info('Rakuten API Response Step 1:', (array)$result);

                // APIの成功判定を厳格にする
                // 楽天Cpaasの仕様に基づき、successがtrueかつrequest_idがある場合のみ次へ
                if (isset($result['success']) && $result['success'] === true && isset($result['request_id'])) {
                    $request->session()->put('first_entry.tel', $validated['tel']);
                    $request->session()->put('first_entry.sms_request_id', $result['request_id']);
                    $request->session()->put('first_entry.sms_verified', false);
                    $request->session()->put('first_entry.current_step', 2);

                    return redirect()->route('first-entry.show', ['step' => 2]);
                } else{
                    dd("hey");
                }

                // --- ここに到達したということはAPI送信に失敗している ---

                // 失敗の理由をログに残す
                \Log::error('SMS Send Failed:', (array)$result);

                // 元の画面に戻り、エラーメッセージを表示する
                $errorMsg = $result['result_message'] ?? 'SMS送信に失敗しました。APIの設定を確認してください。';
                
                return back()
                    ->withInput()
                    ->withErrors(['tel' => $errorMsg]);


            // case 2:
                // $validated = $request->validate([
                //     'sms_code' => ['required', 'digits:6'],
                // ], [
                //     'sms_code.required' => '認証コードを入力してください。',
                //     'sms_code.digits' => '認証コードは6桁で入力してください。',
                // ]);

                // $sessionCode = $request->session()->get('first_entry.sms_code');

                // if (!$sessionCode) {
                //     return redirect()
                //         ->route('first-entry.show', ['step' => 1])
                //         ->withErrors([
                //             'sms_code' => '認証コードの有効期限が切れました。もう一度お試しください。',
                //         ]);
                // }

                // if ($validated['sms_code'] !== $sessionCode) {
                //     return back()
                //         ->withInput()
                //         ->withErrors([
                //             'sms_code' => '認証コードが正しくありません。',
                //         ]);
                // }

                // $request->session()->put('first_entry.sms_verified', true);
                // $request->session()->forget('first_entry.sms_code');
                // $request->session()->put('first_entry.current_step', 3);

                // return redirect()->route('first-entry.show', ['step' => 3]);

            case 2:
                // 1. バリデーション
                $validated = $request->validate([
                    'sms_code' => ['required', 'digits:6'],
                ], [
                    'sms_code.required' => '認証コードを入力してください。',
                    'sms_code.digits' => '認証コードは6桁で入力してください。',
                ]);

                // 2. セッションから requestId を取得（case 1 で保存しておく必要があります）
                $requestId = $request->session()->get('first_entry.sms_request_id');

                if (!$requestId) {
                    return redirect()
                        ->route('first-entry.show', ['step' => 1])
                        ->withErrors(['sms_code' => 'セッションがタイムアウトしました。最初からやり直してください。']);
                }

                // 3. サービスを呼び出してAPIで検証
                // ※ $this->cpaasService は事前にインジェクションしている前提
                $result = $this->smsService->verifyPin($requestId, $validated['sms_code']);

                // 4. 結果判定 (APIのレスポンス形式に合わせて調整してください)
                if ($result && isset($result['success']) && $result['success'] === true) {
                    // 認証成功：次のステップへ
                    $request->session()->put('first_entry.sms_verified', true);
                    $request->session()->put('first_entry.current_step', 3);

                    return redirect()->route('first-entry.show', ['step' => 3]);
                } else {
                    // 認証失敗
                    \Log::error('SMS Verify Failed:', (array)$result);
                    return back()->withErrors([
                        'sms_code' => '認証コードが正しくありません。もう一度入力してください。',
                    ]);
                }
            case 3:
                $validated = $request->validate([
                    'work_area' => ['required', 'string'],
                ], [
                    'work_area.required' => '勤務エリアを選択してください。',
                ]);

                // session保存
                $request->session()->put('first_entry.work_area', $validated['work_area']);

                // 次のステップへ
                $request->session()->put('first_entry.current_step', 4);

                return redirect()->route('first-entry.show', ['step' => 4]);

            case 4:
                $validated = $request->validate([
                    'last_name'        => ['required', 'string', 'max:100'],
                    'first_name'       => ['required', 'string', 'max:100'],
                    'last_name_kana'   => ['required', 'string', 'max:100'],
                    'first_name_kana'  => ['required', 'string', 'max:100'],
                    'gender'           => ['required', 'in:男性,女性'],
                    'birthday'         => ['required', 'date', 'before_or_equal:' . now()->subYears(16)->format('Y-m-d')],
                    'blood_type'       => ['required', 'in:A,B,O,AB'],
                    'belonging'        => ['required', 'in:学生,その他'],
                    'school_name'      => ['nullable', 'required_if:belonging,学生', 'string', 'max:255'],
                    'other_belonging'  => ['nullable', 'required_if:belonging,その他', 'string', 'max:255'],
                ], [
                    'last_name.required'          => '姓を入力してください。',
                    'first_name.required'         => '名を入力してください。',
                    'last_name_kana.required'     => 'セイを入力してください。',
                    'first_name_kana.required'    => 'メイを入力してください。',
                    'gender.required'             => '性別を選択してください。',
                    'birthday.required'           => '生年月日を入力してください。',
                    'birthday.date'               => '正しい生年月日を入力してください。',
                    'birthday.before_or_equal'    => '16歳未満の方はご登録できません。',
                    'blood_type.required'         => '血液型を選択してください。',
                    'belonging.required'          => '所属を選択してください。',
                    'school_name.required_if'     => '学生の場合は学校名を入力してください。',
                    'other_belonging.required_if' => 'その他の場合は内容を入力してください。',
                ]);

                $request->session()->put('first_entry.last_name', $validated['last_name']);
                $request->session()->put('first_entry.first_name', $validated['first_name']);
                $request->session()->put('first_entry.last_name_kana', $validated['last_name_kana']);
                $request->session()->put('first_entry.first_name_kana', $validated['first_name_kana']);
                $request->session()->put('first_entry.gender', $validated['gender']);
                $request->session()->put('first_entry.birthday', $validated['birthday']);
                $request->session()->put('first_entry.blood_type', $validated['blood_type']);
                $request->session()->put('first_entry.belonging', $validated['belonging']);
                $request->session()->put('first_entry.school_name', $validated['school_name'] ?? null);
                $request->session()->put('first_entry.other_belonging', $validated['other_belonging'] ?? null);

                $request->session()->put('first_entry.current_step', 5);

                return redirect()->route('first-entry.show', ['step' => 5]);

            case 5:

                $hasSessionPhoto = $request->session()->has('first_entry.photo_path');
                $hasNewUpload = $request->hasFile('photo');

                // どっちも無いときだけバリデーション
                if (!$hasSessionPhoto && !$hasNewUpload) {
                    $request->validate([
                        'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
                    ], [
                        'photo.required' => '顔写真をアップロードしてください。',
                        'photo.image'    => '画像ファイルを選択してください。',
                        'photo.mimes'    => '顔写真は jpg / jpeg / png / webp のいずれかでアップロードしてください。',
                        'photo.max'      => '顔写真は5MB以下でアップロードしてください。',
                    ]);
                }

                // 新しいアップロードがあれば差し替え
                if ($hasNewUpload) {

                    // 古い画像削除（あれば）
                    $oldPhotoPath = $request->session()->get('first_entry.photo_path');
                    if ($oldPhotoPath && \Storage::disk('public')->exists($oldPhotoPath)) {
                        \Storage::disk('public')->delete($oldPhotoPath);
                    }

                    $photoPath = $request->file('photo')->store('first-entry/photos', 'public');

                    $request->session()->put('first_entry.photo_path', $photoPath);
                    $request->session()->put('first_entry.photo_name', $request->file('photo')->getClientOriginalName());
                    $request->session()->put('first_entry.photo_mime', $request->file('photo')->getMimeType());
                }

                // sessionに既存 or 新規がある前提で進む
                $request->session()->put('first_entry.current_step', 6);

                return redirect()->route('first-entry.show', ['step' => 6]);

            case 6:
                // step5 の画像がない場合は step5 に戻す
                if (!$request->session()->has('first_entry.photo_path')) {
                    return redirect()
                        ->route('first-entry.show', ['step' => 5])
                        ->withErrors(['photo' => '顔写真が見つかりません。もう一度アップロードしてください。']);
                }

                $action = $request->input('action');

                // 「再アップロード」押下時
                if ($action === 'reupload') {
                    $request->session()->put('first_entry.current_step', 5);
                    return redirect()->route('first-entry.show', ['step' => 5]);
                }

                // 「次へ」押下時
                if ($action === 'next') {
                    $request->validate([
                        'photo_check_clear'   => ['accepted'],
                        'photo_check_no_edit' => ['accepted'],
                    ], [
                        'photo_check_clear.accepted'   => '「顔写真が鮮明に映っている」にチェックを入れてください。',
                        'photo_check_no_edit.accepted' => '「手ブレ、加工のない写真である」にチェックを入れてください。',
                    ]);

                    $request->session()->put('first_entry.current_step', 7);

                    return redirect()->route('first-entry.show', ['step' => 7]);
                }

                // 想定外の送信時
                return redirect()
                    ->route('first-entry.show', ['step' => 6])
                    ->withErrors(['action' => '操作を選択してください。']);
            
            case 7:
                if ($request->input('action') === 'reupload') {
                    $request->session()->put('first_entry.current_step', 6);
                    return redirect()->route('first-entry.show', ['step' => 6]);
                }

                $hasSessionPhoto = $request->session()->has('first_entry.identification_photo_path');
                $hasNewUpload = $request->hasFile('identification');

                // バリデーション
                $request->validate([
                    'identification_type' => ['required'],
                    'identification' => $hasSessionPhoto ? ['nullable','image','mimes:jpg,jpeg,png,webp','max:5120']
                                                        : ['required','image','mimes:jpg,jpeg,png,webp','max:5120'],
                ], [
                    'identification_type.required' => '本人確認方法を選択してください。',
                    'identification.required' => '本人確認書類をアップロードしてください。',
                    'identification.image' => '画像ファイルを選択してください。',
                    'identification.mimes' => 'jpg / jpeg / png / webpのみ対応しています。',
                    'identification.max' => '5MB以下にしてください。',
                ]);

                // ラジオ保存
                $request->session()->put('first_entry.identification_type', $request->input('identification_type'));

                // 新規アップロード時
                if ($hasNewUpload) {

                    // 古い削除
                    $old = $request->session()->get('first_entry.identification_photo_path');
                    if ($old && \Storage::disk('public')->exists($old)) {
                        \Storage::disk('public')->delete($old);
                    }

                    $file = $request->file('identification');
                    $path = $file->store('first-entry/identification', 'public');

                    $request->session()->put('first_entry.identification_photo_path', $path);
                    $request->session()->put('first_entry.identification_photo_name', $file->getClientOriginalName());
                }

                $request->session()->put('first_entry.current_step', 8);

                return redirect()->route('first-entry.show', ['step' => 8]);

            case 8:
                // step5 の画像がない場合は step5 に戻す
                if (!$request->session()->has('first_entry.identification_photo_path')) {
                    return redirect()
                        ->route('first-entry.show', ['step' => 7])
                        ->withErrors(['identification' => '本人確認書類が見つかりません。もう一度アップロードしてください。']);
                }

                $action = $request->input('action');

                // 「再アップロード」押下時
                if ($action === 'reupload') {
                    $request->session()->put('first_entry.current_step', 7);
                    return redirect()->route('first-entry.show', ['step' => 7]);
                }

                // 「次へ」押下時
                if ($action === 'next') {
                    $request->validate([
                        'identification_photo_check_clear'   => ['accepted'],
                        'identification_photo_check_no_edit' => ['accepted'],
                    ], [
                        'identification_photo_check_clear.accepted'   => '「写真が鮮明に映っている」にチェックを入れてください。',
                        'identification_photo_check_no_edit.accepted' => '「手ブレ、光反射していない写真である」にチェックを入れてください。',
                    ]);

                    $request->session()->put('first_entry.current_step', 9);

                    return redirect()->route('first-entry.show', ['step' => 9]);
                }

                // 想定外の送信時
                return redirect()
                    ->route('first-entry.show', ['step' => 8])
                    ->withErrors(['action' => '操作を選択してください。']);

            case 9:
                if ($request->input('action') === 'reupload') {
                    $request->session()->put('first_entry.current_step', 8);

                    return redirect()->route('first-entry.show', ['step' => 8]);
                }

                $hasSessionPhoto = $request->session()->has('first_entry.foreigner_identification_photo_path');
                $hasNewUpload = $request->hasFile('foreigner_identification');

                $request->validate([
                    'foreigner_identification_type' => ['nullable', 'array'],
                    'foreigner_identification_type.*' => ['string'],
                    'foreigner_identification_other_content' => [
                        'nullable',
                        'required_if:foreigner_identification_type.*,その他',
                        'string',
                        'max:255',
                    ],
                    'foreigner_identification' => $hasSessionPhoto
                        ? ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120']
                        : ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
                ], [
                    'foreigner_identification_other_content.required_if' => 'その他を選択した場合は内容を入力してください。',
                    'foreigner_identification.image' => '画像ファイルを選択してください。',
                    'foreigner_identification.required' => '在留関連書類をアップロードしてください。',
                    'foreigner_identification.mimes' => 'jpg / jpeg / png / webpのみ対応しています。',
                    'foreigner_identification.max' => '5MB以下にしてください。',
                ]);

                $request->session()->put(
                    'first_entry.foreigner_identification_type',
                    $request->input('foreigner_identification_type', [])
                );

                $request->session()->put(
                    'first_entry.foreigner_identification_other_content',
                    $request->input('foreigner_identification_other_content')
                );

                if ($hasNewUpload) {
                    $old = $request->session()->get('first_entry.foreigner_identification_photo_path');
                    if ($old && \Storage::disk('public')->exists($old)) {
                        \Storage::disk('public')->delete($old);
                    }

                    $file = $request->file('foreigner_identification');
                    $path = $file->store('first-entry/foreigner-identification', 'public');

                    $request->session()->put('first_entry.foreigner_identification_photo_path', $path);
                    $request->session()->put('first_entry.foreigner_identification_photo_name', $file->getClientOriginalName());
                }

                $request->session()->put('first_entry.current_step', 10);

                return redirect()->route('first-entry.show', ['step' => 10]);

            case 10:
                // step9 の画像がない場合は step9 に戻す
                if (!$request->session()->has('first_entry.foreigner_identification_photo_path')) {
                    return redirect()
                        ->route('first-entry.show', ['step' => 9])
                        ->withErrors(['foreigner_identification' => '本人確認書類が見つかりません。もう一度アップロードしてください。']);
                }

                $action = $request->input('action');

                // 「再アップロード」押下時
                if ($action === 'reupload') {
                    $request->session()->put('first_entry.current_step', 9);
                    return redirect()->route('first-entry.show', ['step' => 9]);
                }

                // 「次へ」押下時
                if ($action === 'next') {
                    $request->validate([
                        'foreigner_identification_photo_check_clear'   => ['accepted'],
                        'foreigner_identification_photo_check_no_edit' => ['accepted'],
                    ], [
                        'foreigner_identification_photo_check_clear.accepted'   => '「写真が鮮明に映っている」にチェックを入れてください。',
                        'foreigner_identification_photo_check_no_edit.accepted' => '「手ブレ、光反射していない写真である」にチェックを入れてください。',
                    ]);

                    $request->session()->put('first_entry.current_step', 11);

                    return redirect()->route('first-entry.show', ['step' => 11]);
                }

                // 想定外の送信時
                return redirect()
                    ->route('first-entry.show', ['step' => 10])
                    ->withErrors(['action' => '操作を選択してください。']);

            default:
                return back();
        }
    }

    /**
     * 認証コードを再送する
     */
    public function resendSmsCode(Request $request)
    {
        // セッションから前回の request_id を取得
        $requestId = $request->session()->get('first_entry.sms_request_id');

        if (!$requestId) {
            // IDがない場合はステップ1（番号入力）からやり直し
            return redirect()->route('first-entry.show', ['step' => 1])
                ->withErrors(['tel' => 'セッションが切れました。もう一度番号を入力してください。']);
        }

        // 楽天APIの再送エンドポイントを叩く
        $result = $this->smsService->resendPin($requestId);

        // 成功時は success: true が返る仕様を想定
        if (isset($result['success']) && $result['success'] === true) {
            return redirect()
                ->route('first-entry.show', ['step' => 2])
                ->with('status', '認証コードを再送しました。');
        }

        // 再送に失敗した場合のエラーハンドリング
        return back()->withErrors([
            'sms_code' => $result['result_message'] ?? '認証コードの再送に失敗しました。'
        ]);
    }
}