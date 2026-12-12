/**
 * Passkey / WebAuthn client cho Portal.
 *
 * Bọc `@laravel/passkeys` (client chính thức của Laravel Fortify) và expose
 * qua window.PortalPasskey để dùng trong Blade + Alpine.
 *
 * Nguồn: vendor route do Fortify đăng ký khi bật Features::passkeys():
 *   GET  /passkeys/login/options    -> options cho navigator.credentials.get()
 *   POST /passkeys/login            -> verify + login
 *   GET  /user/passkeys/options     -> options cho navigator.credentials.create()
 *   POST /user/passkeys             -> lưu credential
 *   DELETE /user/passkeys/{id}      -> xoá
 *
 * Relying Party ID = diepxuan.io.vn (config/fortify.php) -> passkey dùng
 * chung cho mọi subdomain *.diepxuan.io.vn.
 */
import { Passkeys } from "@laravel/passkeys";

Passkeys.configure({});

window.PortalPasskey = {
    /** Browser có hỗ trợ WebAuthn không. */
    isSupported() {
        return Passkeys.isSupported();
    },

    /**
     * Đăng nhập bằng passkey (guest).
     *
     * @param {boolean} remember
     * @returns {Promise<{ok: boolean, redirect?: string, error?: string}>}
     */
    async login(remember = false) {
        if (!Passkeys.isSupported()) {
            return { ok: false, error: "Trình duyệt không hỗ trợ passkey." };
        }

        try {
            const result = await Passkeys.verify({ remember });

            return { ok: true, redirect: result?.redirect ?? "/" };
        } catch (error) {
            // Người dùng bấm Cancel -> không phải lỗi, im lặng.
            if (
                error?.name === "NotAllowedError" ||
                error?.name === "AbortError"
            ) {
                return { ok: false, cancelled: true };
            }

            return {
                ok: false,
                error: error?.message ?? "Đăng nhập passkey thất bại.",
            };
        }
    },

    /**
     * Đăng ký passkey mới cho user đang đăng nhập.
     *
     * @param {string} name Tên gợi nhớ, vd "MacBook cua Sep"
     * @returns {Promise<{ok: boolean, credential?: object, error?: string}>}
     */
    async register(name) {
        if (!Passkeys.isSupported()) {
            return { ok: false, error: "Trình duyệt không hỗ trợ passkey." };
        }

        try {
            const credential = await Passkeys.register({ name });

            return { ok: true, credential };
        } catch (error) {
            if (
                error?.name === "NotAllowedError" ||
                error?.name === "AbortError"
            ) {
                return { ok: false, cancelled: true };
            }

            // Fortify yeu cau xac nhan mat khau truoc khi tao passkey
            // (Features::passkeys(['confirmPassword' => true])).
            // Tra ve co 'passwordRequired' de view redirect sang
            // /user/confirm-password?redirect=... thay vi bao loi kho hieu.
            const status = error?.status ?? error?.response?.status ?? null;

            if (
                423 === status ||
                /password.?confirm/i.test(error?.message ?? "")
            ) {
                return { ok: false, passwordRequired: true };
            }

            return {
                ok: false,
                error: error?.message ?? "Tạo passkey thất bại.",
            };
        }
    },

    /** Đăng ký autofill (browser gợi ý passkey ngay ở ô email). */
    async autofill() {
        if (!(await Passkeys.isAutofillSupported())) {
            return { ok: false, unsupported: true };
        }

        try {
            const result = await Passkeys.autofill();

            return result
                ? { ok: true, redirect: result?.redirect ?? "/" }
                : { ok: false };
        } catch {
            return { ok: false };
        }
    },

    cancel() {
        Passkeys.cancel();
    },
};

/**
 * Dang ky Alpine component.
 *
 * KHONG dung @push('scripts') trong Blade: view con render TRUOC layout nen
 * @push dat sau </x-guest-layout> se chay SAU khi layout da render @stack
 * -> script khong vao HTML -> "passkeyLogin is not defined".
 * Dang ky qua 'alpine:init' thi luon san sang truoc Alpine init.
 */
document.addEventListener("alpine:init", () => {
    if (!window.Alpine) {
        return;
    }

    // Nut "Dang nhap bang Passkey" o /login.
    window.Alpine.data("passkeyLogin", () => ({
        supported: false,
        busy: false,
        error: "",

        init() {
            this.detect();
        },

        detect(tries = 0) {
            if (!window.PortalPasskey) {
                if (tries < 30) {
                    setTimeout(() => this.detect(tries + 1), 100);
                }

                return;
            }

            this.supported = window.PortalPasskey.isSupported();
        },

        async login() {
            this.busy = true;
            this.error = "";

            const result = await window.PortalPasskey.login(true);

            this.busy = false;

            if (result.ok) {
                window.location.href = result.redirect;

                return;
            }

            if (!result.cancelled) {
                this.error = result.error ?? "";
            }
        },
    }));

    // Muc quan ly passkey o /user/profile.
    window.Alpine.data("passkeyManage", () => ({
        supported: false,
        busy: false,
        name: "",
        error: "",

        init() {
            this.detect();
            this.name = this.suggestName();
        },

        detect(tries = 0) {
            if (!window.PortalPasskey) {
                if (tries < 30) {
                    setTimeout(() => this.detect(tries + 1), 100);
                }

                return;
            }

            this.supported = window.PortalPasskey.isSupported();
        },

        suggestName() {
            const ua = navigator.userAgent;

            if (/Macintosh/.test(ua)) return "MacBook / iMac";
            if (/iPhone/.test(ua)) return "iPhone";
            if (/iPad/.test(ua)) return "iPad";
            if (/Android/.test(ua)) return "Android";
            if (/Windows/.test(ua)) return "Windows PC";

            return "Thiết bị của tôi";
        },

        async register() {
            const name = (this.name || "").trim();

            if (!name) {
                this.error = "Vui lòng nhập tên gợi nhớ.";

                return;
            }

            this.busy = true;
            this.error = "";

            const result = await window.PortalPasskey.register(name);

            this.busy = false;

            if (!result.ok) {
                // Fortify yeu cau xac nhan mat khau truoc khi tao passkey.
                if (result.passwordRequired) {
                    window.location.href =
                        "/user/confirm-password?redirect=" +
                        encodeURIComponent(window.location.pathname);

                    return;
                }

                if (!result.cancelled) {
                    this.error = result.error ?? "";
                }

                return;
            }

            this.$wire.passkeyCreated(name);
        },
    }));
});
