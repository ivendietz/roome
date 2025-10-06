import { ref, type Component } from "vue";

const isOpen = ref(false);
const closeOnBackdropClick = ref(true);
const dialogTitle = ref("");
const dialogContent = ref<Component | null>(null);
const dialogProps = ref({});

export function useDialog() {

    const openDialog = (title: string, component: Component, props: object = {},  closeOnBackdrop: boolean = true) => {
        dialogTitle.value = title;
        dialogContent.value = component;
        isOpen.value = true;
        dialogProps.value = props;
        closeOnBackdropClick.value = closeOnBackdrop;
    }

    const closeDialog = () => {
        isOpen.value = false;
        dialogTitle.value = "";
        dialogContent.value = null;
        closeOnBackdropClick.value = true;
        dialogProps.value = {};
    }

    return {
        openDialog,
        closeDialog,
        closeOnBackdropClick,
        isOpen,
        dialogTitle,
        dialogContent,
        dialogProps
    }


}
