<script setup lang="ts">
import RButton from "@components/inputs/RButton/RButton.vue";
import SubmitIcon from "@components/icons/SubmitIcon.vue";
import type { Room } from "@/types/Room";
import Layout from "@components/Layout/Layout.vue";
import RSwitch from "@components/inputs/RSwitch/RSwitch.vue";
import RInput from "@components/inputs/RInput/RInput.vue";
import MetaDataInfo from "@components/MetaDataInfo/MetaDataInfo.vue";
import {formatDateAndTime} from "@/utils/formating";
import { useDialog } from "@components/Dialog/useDialog";
import { useForm } from "@inertiajs/vue3";
import Alert from "@components/Alert/Alert.vue";

const form = useForm({
    password: '',
});

const updateRoom = () => {
    form.post(`/admin/login`, {
        onFinish: () => {
            form.reset();
        }
    });
};
</script>


<template>
    <Layout page-titel="Login">
        <div class="mb-6 max-w-2xl mx-auto">
            <h2 class="text-3xl font-bold text-dark">Login</h2>
            <p class="mt-1 text-gray-600">Melden Sie sich für die Administration an.</p>
        </div>
        <div class="bg-white shadow-xl rounded-xl p-6 sm:p-8 lg:p-10 max-w-2xl mx-auto">
            <Alert v-if="$page.props.errors" class="mb-4" color="red" label="Fehler">{{ $page.props.errors }}</Alert>
            <form class="space-y-6" @submit.prevent="updateRoom">

                <RInput v-model="form.password" type="password" label="Passwort" />

                <div class="pt-6">
                    <RButton type="submit" color="primary" :icon="SubmitIcon">
                        Anmelden
                    </RButton>
                </div>
            </form>
        </div>
    </Layout>
</template>

<style scoped>

</style>
