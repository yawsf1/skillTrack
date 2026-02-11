<script setup>
import { ref, onMounted } from "vue";
import { useRouter, useRoute } from "vue-router";
import { useAuthStore } from "@/stores/auth";

const router = useRouter();
const route = useRoute();
const authStore = useAuthStore();

const isProcessing = ref(true);
const error = ref(null);

onMounted(async () => {
    await handleCallback();
});

const handleCallback = async () => {
    try {
        const { token, error: authError } = route.query;

        if (authError) {
            error.value = getErrorMessage(authError);
            isProcessing.value = false;
            return;
        }

        if (!token) {
            error.value = "No authentication token received";
            isProcessing.value = false;
            return;
        }

        authStore.setUser({
            token: token,
            user: null,
        });

        await authStore.fetchUser();

        if (!authStore.isLoggedIn) {
            error.value = "Failed to authenticate user";
            isProcessing.value = false;
            return;
        }
        router.replace("/");
    } catch (err) {
        console.error("Google auth callback error:", err);
        error.value = "An unexpected error occurred during authentication";
        isProcessing.value = false;
    }
};

const getErrorMessage = (errorCode) => {
    const errorMessages = {
        google_auth_failed: "Google authentication failed. Please try again.",
        user_creation_failed: "Failed to create user account.",
        invalid_token: "Invalid authentication token received.",
    };

    return (
        errorMessages[errorCode] || "Authentication failed. Please try again."
    );
};

</script>
