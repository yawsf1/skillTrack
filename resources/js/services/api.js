export async function apiRequest(url, options = {}, withAuth = true) {
    const token = localStorage.getItem("token");

    const headers = options.headers || {};

    if (token && withAuth) {
        headers["Authorization"] = `Bearer ${token}`;
    }

    headers["Accept"] = "application/json";

    const response = await fetch(url, {
        ...options,
        headers,
    });

    if (!response.ok) {
        let errorData = {};
        try {
            errorData = await response.json();
        } catch {}

        const error = new Error(errorData.message || "API Error");
        error.errors = errorData.errors;
        error.status = response.status;
        throw error;
    }

    return response.json();
}
