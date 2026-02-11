<script setup>
import FormRegister1 from "@/components/sections/FormRegister1.vue";
import FormRegister2 from "@/components/sections/FormRegister2.vue";
import { useRegisterStateStore } from "@/stores/registerState";

const form = useRegisterStateStore();
</script>

<template>
    <FormRegister1 v-if="!form.nextPage" />
    <FormRegister2
        v-else
        :firstName="form.first_name"
        :lastName="form.last_name"
    />
</template>

<style scoped>
.message {
    color: red;
}
</style>
