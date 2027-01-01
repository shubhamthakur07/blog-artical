import { onBeforeUnmount, onMounted, watch } from 'vue';

export function useSchemaMarkup(getter, scope = 'page') {
    const clearExisting = () => {
        if (typeof document === 'undefined') return;
        document.head.querySelectorAll(`script[data-dynamic-schema="${scope}"]`).forEach((el) => el.remove());
    };

    const applySchema = (raw) => {
        if (typeof document === 'undefined') return;
        clearExisting();

        const trimmed = (raw || '').trim();
        if (!trimmed) return;

        if (/<script\b/i.test(trimmed)) {
            const container = document.createElement('div');
            container.innerHTML = trimmed;
            container.querySelectorAll('script').forEach((node) => {
                const script = document.createElement('script');
                script.type = node.getAttribute('type') || 'application/ld+json';
                script.dataset.dynamicSchema = scope;
                script.textContent = node.textContent || '';
                document.head.appendChild(script);
            });
            return;
        }

        const script = document.createElement('script');
        script.type = 'application/ld+json';
        script.dataset.dynamicSchema = scope;
        script.textContent = trimmed;
        document.head.appendChild(script);
    };

    onMounted(() => {
        applySchema(getter());
    });

    watch(getter, (newVal) => {
        applySchema(newVal);
    });

    onBeforeUnmount(() => {
        clearExisting();
    });
}
