import { defineStore } from "pinia";
import { useAuthStore } from "./auth";

export const useRegisterStateStore = defineStore("registerState", {
    state: () => ({
        last_name: "",
        first_name: "",
        user_name: "",
        email: "",
        avatar: "",
        password: "",
        passwordConfirm: "",
        message: "",
        nextPage: false,
    }),

    actions: {
        validateEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        },

        validateStringLength(value, min = 3, max = 255) {
            return value.trim().length >= min && value.trim().length <= max;
        },

        validateMaxLength(value, max = 255) {
            return value.trim().length <= max;
        },

        async isFirstFormValid() {
            this.message = "";
            this.nextPage = false;

            if (!this.email.trim()) {
                this.message = "L'email est obligatoire";
                return false;
            }

            if (!this.validateStringLength(this.email)) {
                this.message = "L'email doit être entre 3 et 255 caractères";
                return false;
            }

            if (!this.validateEmail(this.email)) {
                this.message = "L'email est invalide";
                return false;
            }

            if (!this.validateMaxLength(this.last_name)) {
                this.message = "Le nom doit être inférieur à 255 caractères";
                return false;
            }

            if (!this.validateMaxLength(this.first_name)) {
                this.message = "Le prénom doit être inférieur à 255 caractères";
                return false;
            }

            const auth = useAuthStore();

            const result = await auth.checkEmail(this.email);
            console.log(result);
            if (!result.success) {
                this.nextPage = false;
                this.message = result.message;
                return false;
            }

            this.nextPage = true;
            return true;
        },

        async isFormTwoComplete() {
            this.message = "";
            this.nextPage = true;

            if (!this.user_name.trim()) {
                this.message = "Le nom de l'utilisateur est obligatoire";
                return false;
            }

            if (!this.validateStringLength(this.user_name)) {
                this.message =
                    "Le nom de l'utilisateur doit être entre 3 et 255 caractères";
                return false;
            }

            if (!this.password.trim()) {
                this.message = "Le mot de passe est obligatoire";
                return false;
            }

            if (!this.validateStringLength(this.password)) {
                this.message =
                    "Le mot de passe doit être entre 3 et 255 caractères";
                return false;
            }
            if (this.password !== this.passwordConfirm) {
                this.message = "Les mots de passe ne correspondent pas";
                return false;
            }

            const auth = useAuthStore();

            const result = await auth.register({
                last_name: this.last_name,
                first_name: this.first_name,
                user_name: this.user_name,
                email: this.email,
                avatar: this.avatar,
                password: this.password,
                password_confirmation: this.passwordConfirm,
            });

            if (!result.success) {
                this.message = result.message;
                return false;
            }
            return true;
        },
    },
});
