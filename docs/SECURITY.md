# Security

READ_CALL_LOG فقط هنگام Sync درخواست می‌شود؛ READ_CONTACTS و جمع‌آوری پس‌زمینه وجود ندارد. Token با AES-GCM و Android Keystore نگهداری می‌شود. secrets سرور در /etc/callsync/config.ini با مجوز 640 باشند.
