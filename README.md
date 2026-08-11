# CallSync

اپ Native Kotlin/Compose شماره‌های موبایل ایران را پس از اقدام صریح کاربر از Call Log می‌خواند، canonical و در Room صف می‌کند و به API سبک PHP/MariaDB می‌فرستد. نام مخاطب، زمان، مدت یا جهت تماس ذخیره نمی‌شود.

Build: JDK 17، SDK 36 و Gradle 8.9؛ فرمان gradle :mobile:test :mobile:lint :mobile:assembleRelease.

Server: روی Ubuntu از ریشه مخزن sudo bash server/deploy/setup_server.sh را اجرا و سپس config و Nginx را طبق نمونه تنظیم کنید. برای Release باید دامنه‌ای به 193.105.234.61 وصل و TLS معتبر نصب شود.
