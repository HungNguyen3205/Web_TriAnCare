#!/usr/bin/env bash
# Cập nhật website trên cPanel từ GitHub.
# Dùng: bash ~/triancare/scripts/update.sh
set -euo pipefail

cd "$(dirname "$0")/.."

branch="$(git rev-parse --abbrev-ref HEAD)"
before="$(git rev-parse --short HEAD)"

# File bị sửa trực tiếp trên server sẽ làm git pull thất bại: báo rõ rồi dừng.
if [ -n "$(git status --porcelain --untracked-files=no)" ]; then
    echo "Co file bi sua truc tiep tren server, chua cap nhat:"
    git status --short --untracked-files=no
    echo
    echo "Neu muon bo cac thay doi nay va lay ban tren GitHub, chay:"
    echo "  cd $(pwd) && git checkout -- . && bash scripts/update.sh"
    exit 1
fi

git pull --ff-only origin "$branch"

after="$(git rev-parse --short HEAD)"
if [ "$before" = "$after" ]; then
    echo "Da la ban moi nhat ($after), khong co gi thay doi."
else
    echo "Da cap nhat: $before -> $after"
    git log --oneline "$before..$after"
fi
