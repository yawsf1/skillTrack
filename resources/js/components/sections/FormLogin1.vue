<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "@/stores/auth";
import { apiRequest } from "@/services/api.js";

const router = useRouter();
const auth = useAuthStore();

const email = ref("");
const password = ref("");
const message = ref("");
const showPassword = ref(false);
const isGoogleLoading = ref(false);

function validateEmail(emailValue) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(emailValue);
}

function togglePassword() {
    showPassword.value = !showPassword.value;
}

async function handleLogin() {
    message.value = "";

    if (!email.value.trim()) {
        message.value = "L'email est obligatoire";
        return;
    }
    if (!validateEmail(email.value)) {
        message.value = "L'email est invalide";
        return;
    }
    if (!password.value.trim()) {
        message.value = "Le mot de passe est obligatoire";
        return;
    }

    const result = await auth.login({
        email: email.value,
        password: password.value,
    });

    if (!result.success) {
        message.value = result.message || "Échec de la connexion";
        return;
    }

    router.push("/");
}

async function handleGoogleAuth() {
    try {
        isGoogleLoading.value = true;
        message.value = "";

        const data = await apiRequest("/api/auth/google/redirect", {
            method: "GET",
        });

        if (data.url) {
            window.location.href = data.url;
        } else {
            throw new Error("No redirect URL received");
        }
    } catch (error) {
        console.error("Google OAuth error:", error);
        message.value = "Échec de l'initialisation de Google. Réessayez.";
        isGoogleLoading.value = false;
    }
}
</script>

<template>
    <div class="auth-container">
        <div class="form-header">
            <h2>Connexion</h2>
            <p class="subtitle">Bienvenue ! Connectez-vous à votre compte</p>
        </div>

        <button
            type="button"
            class="btn-google"
            @click="handleGoogleAuth"
            :disabled="auth.isLoading || isGoogleLoading"
        >
            <svg
                width="18"
                height="18"
                viewBox="0 0 18 18"
                xmlns="http://www.w3.org/2000/svg"
            >
                <path
                    d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844c-.209 1.125-.843 2.078-1.796 2.717v2.258h2.908c1.702-1.567 2.684-3.874 2.684-6.615z"
                    fill="#4285F4"
                />
                <path
                    d="M9.003 18c2.43 0 4.467-.806 5.956-2.184l-2.908-2.258c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332C2.438 15.983 5.482 18 9.003 18z"
                    fill="#34A853"
                />
                <path
                    d="M3.964 10.707c-.18-.54-.282-1.117-.282-1.707 0-.593.102-1.17.282-1.709V4.958H.957C.347 6.173 0 7.548 0 9c0 1.452.348 2.827.957 4.042l3.007-2.335z"
                    fill="#FBBC05"
                />
                <path
                    d="M9.003 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.464.891 11.426 0 9.003 0 5.482 0 2.438 2.017.957 4.958L3.964 7.29c.708-2.127 2.692-3.71 5.039-3.71z"
                    fill="#EA4335"
                />
            </svg>
            <span v-if="!isGoogleLoading">Continuer avec Google</span>
            <span v-else>Redirection...</span>
        </button>

        <div class="divider">
            <span>ou</span>
        </div>

        <form class="form-content" @submit.prevent="handleLogin">
            <div class="input-group">
                <label for="email">Email</label>
                <input
                    id="email"
                    v-model="email"
                    type="email"
                    placeholder="votreemail@exemple.com"
                    :disabled="auth.isLoading"
                />
            </div>

            <div class="input-group">
                <label for="password">Mot de passe</label>
                <div class="password-wrapper">
                    <input
                        id="password"
                        v-model="password"
                        :type="showPassword ? 'text' : 'password'"
                        placeholder="Entrez votre mot de passe"
                        :disabled="auth.isLoading"
                    />
                    <button
                        type="button"
                        class="toggle-btn"
                        @click="togglePassword"
                        :disabled="auth.isLoading"
                    >
                        {{ showPassword ? "masquer" : "voir" }}
                    </button>
                </div>
            </div>

            <p v-if="message" class="error-message">
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="16"
                    height="16"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                {{ message }}
            </p>

            <button
                type="submit"
                class="btn-primary"
                :disabled="auth.isLoading"
            >
                <span v-if="!auth.isLoading">Se connecter</span>
                <span v-else>Connexion...</span>
            </button>
        </form>

        <div class="form-footer">
            <p>
                Vous n'avez pas de compte ?
                <router-link to="/register" class="link">
                    Inscrivez-vous
                </router-link>
            </p>
        </div>
    </div>
</template>

<style scoped>
.auth-container {
    background-color: var(--container-bg);
    width: 80%;
    max-width: 550px;
    margin: 0 auto;
    padding: 24px 20px;
    border-radius: 10px;
    box-shadow: var(--shadow-lg);
    border: 1px solid var(--border-color);
    position: relative;
}

.form-header {
    text-align: center;
    margin-bottom: 20px;
}

.form-header h2 {
    font-size: 22px;
    font-weight: 600;
    color: var(--text-primary);
    margin: 0 0 6px 0;
}

.subtitle {
    font-size: 14px;
    color: var(--text-secondary);
    margin: 0;
}

.btn-google {
    width: 100%;
    height: 44px;
    padding: 0 16px;
    font-size: 14px;
    font-weight: 500;
    color: #3c4043;
    background-color: white;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 8px;
}

.btn-google:hover:not(:disabled) {
    background-color: #f8f9fa;
    border-color: var(--primary-color);
}

.btn-google:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.divider {
    display: flex;
    align-items: center;
    text-align: center;
    margin: 16px 0;
}

.divider::before,
.divider::after {
    content: "";
    flex: 1;
    border-bottom: 1px solid var(--border-color);
}

.divider span {
    padding: 0 12px;
    color: var(--text-secondary);
    font-size: 13px;
}

.form-content {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.input-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.input-group label {
    font-size: 14px;
    font-weight: 500;
    color: var(--text-primary);
}

.input-group input {
    width: 100%;
    height: 42px;
    padding: 0 12px;
    font-size: 15px;
    color: var(--text-primary);
    background-color: var(--input-bg);
    border: 1px solid var(--border-color);
    border-radius: 6px;
    outline: none;
    transition: all 0.2s;
    box-sizing: border-box;
}

.input-group input::placeholder {
    color: #9ca3af;
    font-size: 14px;
}

.input-group input:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(8, 131, 149, 0.1);
}

.input-group input:disabled {
    background-color: #f5f5f5;
    cursor: not-allowed;
    opacity: 0.7;
}

.password-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.password-wrapper input {
    padding-right: 70px;
}

.toggle-btn {
    position: absolute;
    right: 8px;
    background: none;
    border: none;
    color: var(--primary-color);
    cursor: pointer;
    padding: 6px 10px;
    font-size: 13px;
    border-radius: 4px;
    transition: all 0.2s;
}

.toggle-btn:hover:not(:disabled) {
    background-color: rgba(8, 131, 149, 0.1);
}

.toggle-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.btn-primary {
    width: 100%;
    height: 46px;
    padding: 0 24px;
    font-size: 15px;
    font-weight: 600;
    color: white;
    background: linear-gradient(
        135deg,
        var(--primary-color),
        var(--primary-hover)
    );
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
    margin-top: 6px;
}

.btn-primary:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(8, 131, 149, 0.3);
}

.btn-primary:active:not(:disabled) {
    transform: translateY(0);
}

.btn-primary:disabled {
    background: #9ca3af;
    cursor: not-allowed;
    transform: none;
}

.error-message {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 12px;
    background-color: var(--error-bg);
    color: var(--error-color);
    border: 1px solid #fecaca;
    border-radius: 6px;
    font-size: 13px;
    margin: 0;
}

.form-footer {
    text-align: center;
    margin-top: 20px;
    padding-top: 16px;
    border-top: 1px solid var(--border-color);
}

.form-footer p {
    font-size: 14px;
    color: var(--text-secondary);
    margin: 0;
}

.link {
    color: var(--primary-color);
    font-weight: 500;
    text-decoration: none;
    transition: color 0.2s;
}

.link:hover {
    color: var(--primary-hover);
    text-decoration: underline;
}

@media (max-width: 640px) {
    .auth-container {
        width: 100%;
        max-width: 420px;
        padding: 24px 20px;
        border-radius: 0;
        box-shadow: none;
        border: none;
        border-top: 1px solid var(--border-color);
    }

    .form-header h2 {
        font-size: 20px;
    }

    .input-group input {
        height: 40px;
        font-size: 16px;
    }

    .btn-primary {
        height: 44px;
    }

    .btn-google {
        height: 42px;
    }
}

@media (prefers-color-scheme: dark) {
    :root {
        --primary-color: #6366f1;
        --primary-hover: #4f46e5;
        --primary-active: #4338ca;
        --error-color: #f87171;
        --error-bg: #1f1416;
        --text-primary: #f9fafb;
        --text-secondary: #d1d5db;
        --border-color: #374151;
        --input-bg: #1f2937;
        --container-bg: #111827;
    }

    .input-group input::placeholder {
        color: #6b7280;
    }

    .input-group input:disabled {
        background-color: #0f1419;
    }

    .btn-google {
        background-color: #1f2937;
        color: #f9fafb;
        border-color: #374151;
    }

    .btn-google:hover:not(:disabled) {
        background-color: #374151;
    }
}
</style>
