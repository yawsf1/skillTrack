import { defineStore } from "pinia";
import { apiRequest } from "@/services/api.js";
import router from "@/router";

export const useAuthStore = defineStore("auth", {
    state: () => ({
        user: null,
        token: localStorage.getItem("token") || null,
        isLoading: false,
    }),

    getters: {
        isLoggedIn: (state) => !!state.user && !!state.token,
        isAdmin: (state) => state.user?.role === "admin",
        isActive: (state) => state.user?.is_active === true,
    },

    actions: {
        setUser(response) {
            this.user = response.user ?? null;
            this.token = response.token ?? null;

            if (this.token) {
                localStorage.setItem("token", this.token);
            } else {
                localStorage.removeItem("token");
            }
        },

        clearAuth() {
            this.user = null;
            this.token = null;
            localStorage.removeItem("token");
        },

        async fetchUser() {
            if (!this.token) {
                this.user = null;
                return;
            }

            try {
                this.isLoading = true;
                const data = await apiRequest("/api/auth/user", {}, this.token);
                this.user = data;
            } catch (error) {
                console.error("Fetch user error:", error);
                this.clearAuth();
            } finally {
                this.isLoading = false;
            }
        },
        async checkEmail(email) {
            try {
                this.isLoading = true;
                const data = await apiRequest("/api/auth/checkEmail", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({
                        email: email,
                    }),
                }, false);
                return { success: true };
            } catch (error) {
                return { success: false, message: error.message };
            } finally {
                this.isLoading = false;
            }
        },
        async login(credentials) {
            try {
                this.isLoading = true;
                const data = await apiRequest("/api/auth/login", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify(credentials),
                });

                this.setUser(data);
                return { success: true };
            } catch (error) {
                return { success: false, message: error.message };
            } finally {
                this.isLoading = false;
            }
        },

        async register(userData) {
            try {
                this.isLoading = true;
                const data = await apiRequest(
                    "/api/auth/register",
                    {
                        method: "POST",
                        headers: { "Content-Type": "application/json" },
                        body: JSON.stringify(userData),
                    },
                    false,
                );
                this.setUser(data);
                return { success: true };
            } catch (error) {
                if (error.errors) {
                    console.log(error);
                    const firstError =
                        Object.values(error.errors)[0]?.[0] ||
                        "Validation error";
                    return { success: false, message: firstError };
                }

                return { success: false, message: error.message || "Error" };
            } finally {
                this.isLoading = false;
            }
        },

        async logout() {
            if (!this.token) return;

            try {
                this.isLoading = true;
                await apiRequest(
                    "/api/auth/logout",
                    { method: "POST" },
                    this.token,
                );
            } catch (error) {
                console.error("Logout error:", error);
            } finally {
                this.isLoading = false;
                this.clearAuth();
            }
        },

        async refreshToken() {
            if (!this.token) return false;

            try {
                this.isLoading = true;

                const data = await apiRequest(
                    "/api/auth/refresh",
                    { method: "POST" },
                    this.token,
                );

                this.token = data.token;
                localStorage.setItem("token", this.token);
                return true;
            } catch (error) {
                console.error("Refresh token error:", error);
                this.clearAuth();
                return false;
            } finally {
                this.isLoading = false;
            }
        },

        async deactivateAccount(password) {
            if (!this.token) return { success: false };
            if (!this.isActive)
                return {
                    success: false,
                    message: "Compte est deja desactive",
                };
            try {
                this.isLoading = true;
                const data = await apiRequest(
                    "/api/auth/deactivate",
                    {
                        method: "POST",
                        headers: { "Content-Type": "application/json" },
                        body: JSON.stringify({ password }),
                    },
                    this.token,
                );

                this.clearAuth();
                return { success: true, message: data.message };
            } catch (error) {
                return { success: false, message: error.message };
            } finally {
                this.isLoading = false;
            }
        },

        async reactivateAccount(email, password) {
            try {
                this.isLoading = true;
                const data = await apiRequest("/api/auth/reactivate", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ email, password }),
                });

                this.setUser(data);
                return { success: true, message: data.message };
            } catch (error) {
                return { success: false, message: error.message };
            } finally {
                this.isLoading = false;
            }
        },

        startTokenRefreshTimer() {
            setInterval(
                () => {
                    if (this.token && this.isLoggedIn) {
                        this.refreshToken();
                    }
                },
                50 * 60 * 1000,
            );
        },
    },
});
