#/bin/bash
curl -k -X POST https://127.0.0.1:8000/api/v1/auth/login \
     -H "Content-Type: application/json" \
     -d "{\"userid\":\"testusr\",\"password\":\"hoge\"}"
