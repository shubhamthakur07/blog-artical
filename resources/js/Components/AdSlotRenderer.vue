<script setup>
import { onMounted, ref, watch } from 'vue';

const props = defineProps({
    code: {
        type: String,
        default: '',
    },
});

const containerRef = ref(null);

const renderScripts = () => {
    if (!containerRef.value || !props.code) return;
    const scripts = containerRef.value.querySelectorAll('script');
    scripts.forEach((oldScript) => {
        const newScript = document.createElement('script');
        Array.from(oldScript.attributes).forEach((attr) => {
            newScript.setAttribute(attr.name, attr.value);
        });
        newScript.textContent = oldScript.textContent;
        oldScript.parentNode.replaceChild(newScript, oldScript);
    });
};

onMounted(renderScripts);
watch(() => props.code, () => {
    setTimeout(renderScripts, 0);
});
</script>

<template>
    <div v-if="code" ref="containerRef" v-html="code" />
</template>
