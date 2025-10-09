import {type Component, shallowRef} from "vue";
import SuccessDialog from "@components/Dialog/atoms/SuccessDialog.vue";

const isOpen = shallowRef(false);
const closeOnBackdropClick = shallowRef(true);
const dialogTitle = shallowRef("");
const dialogContent = shallowRef<Component | null>(null);
const dialogProps = shallowRef({});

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

    const openSuccessDialog = (message: string) => {
        openDialog("Erfolgreich!", SuccessDialog, { message: "Das Team wurde erfolgreich aktualisiert."}, true);
    }

    return {
        openDialog,
        closeDialog,
        closeOnBackdropClick,
        isOpen,
        dialogTitle,
        dialogContent,
        dialogProps,
        openSuccessDialog
    }


}
