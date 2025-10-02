<script setup lang="ts">
import CloseIcon from "@components/icons/CloseIcon.vue";
import {useDialog} from "@components/Dialog/useDialog";
import {ref} from "vue";

const { isOpen, closeDialog, closeOnBackdropClick, dialogContent, dialogTitle } = useDialog();

const isShaking = ref(false);

const handleBackdropClick = () => {
    if (closeOnBackdropClick.value) {
        closeDialog();
    } else {
        isShaking.value = true;
        setTimeout(() => {
            isShaking.value = false;
        }, 800);
    }
};
</script>
<template>
    <Transition
        enter-active-class="duration-300 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="duration-200 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-if="isOpen"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/40 overflow-auto"
            @click="handleBackdropClick"
        >
            <Transition
                enter-active-class="duration-300 ease-out"
                enter-from-class="opacity-0 scale-95"
                enter-to-class="opacity-100 scale-100"
                leave-active-class="duration-200 ease-in"
                leave-from-class="opacity-100 scale-100"
                leave-to-class="opacity-0 scale-95"
            >
                <div
                    :class="[
                        'bg-white rounded-lg shadow-lg flex flex-col min-w-[300px] min-h-[150px] relative transform transition-all',
                        { 'animate-shake': isShaking }
                    ]"
                    @click.stop
                >
                    <div class="flex justify-between items-center p-4 border-b">
                        <h2 class="text-lg font-semibold">{{ dialogTitle }}</h2>
                        <button
                            class="text-gray-500 hover:text-gray-700 cursor-pointer"
                            aria-label="Close dialog"
                            @click="closeDialog"
                        >
                            <CloseIcon />
                        </button>
                    </div>
                    <div class="p-8 flex items-center justify-center flex-grow">
                        <component :is="dialogContent" v-if="dialogContent" />
                    </div>
                </div>
            </Transition>
        </div>
    </Transition>
</template>

<style scoped>
@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(10px); }
    75% { transform: translateX(-10px); }
}

.animate-shake {
    animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
}
</style>
