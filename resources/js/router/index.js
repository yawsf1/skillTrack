import { createRouter, createWebHistory } from "vue-router";

import { useAuthStore } from "@/stores/auth";
import Login from "@/components/pages/Login.vue";
import Register from "@/components/pages/Register.vue";
import Dashboard from "@/components/pages/Dashboard.vue";
import GoogleAuthCallback from "@/components/pages/Googleauthcallback.vue";

const routes = [
    { path: "/login", component: Login },
    { path: "/register", component: Register },
    {
        path: "/auth/callback",
        component: GoogleAuthCallback,
    },
    { path: "/", component: Dashboard, meta: { requiresAuth: true } },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach(async (to, from, next) => {
    const auth = useAuthStore();

    if (auth.token && !auth.user) {
        try {
            await auth.fetchUser();
        } catch (error) {
            console.error("Auth initialization failed:", error);
        }
    }

    if (to.meta.requiresAuth && !auth.isLoggedIn) {
        next("/login");
    } else if (
        (to.path === "/login" || to.path === "/register") &&
        auth.isLoggedIn
    ) {
        next("/");
    } else {
        next();
    }
});

export default router;
