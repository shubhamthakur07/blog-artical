<script setup>
import { useEditor, EditorContent } from '@tiptap/vue-3';
import StarterKit from '@tiptap/starter-kit';
import Link from '@tiptap/extension-link';
import Image from '@tiptap/extension-image';
import Placeholder from '@tiptap/extension-placeholder';
import { watch, onBeforeUnmount, ref } from 'vue';
import {
    Bold,
    Italic,
    Strikethrough,
    Heading2,
    Heading3,
    List,
    ListOrdered,
    Quote,
    Link as LinkIcon,
    Image as ImageIcon,
    Upload,
    Code2,
    Eye,
    Undo,
    Redo,
} from 'lucide-vue-next';

const props = defineProps({
    modelValue: {
        type: String,
        default: '',
    },
    placeholder: {
        type: String,
        default: 'Write your story here...',
    },
});

const emit = defineEmits(['update:modelValue']);

const editor = useEditor({
    content: props.modelValue,
    extensions: [
        StarterKit.configure({
            link: false,
        }),
        Link.configure({
            openOnClick: false,
            HTMLAttributes: { class: 'text-teal-700 underline' },
        }),
        Image.configure({
            HTMLAttributes: { class: 'rounded-lg max-w-full h-auto my-4' },
        }),
        Placeholder.configure({
            placeholder: props.placeholder,
        }),
    ],
    editorProps: {
        attributes: {
            class: 'prose prose-sm sm:prose max-w-none min-h-[280px] p-4 focus:outline-none',
        },
    },
    onUpdate: () => {
        emit('update:modelValue', editor.value.getHTML());
    },
});

const isCodeMode = ref(false);
const htmlCode = ref(props.modelValue || '');

watch(
    () => props.modelValue,
    (val) => {
        if (isCodeMode.value) {
            if ((val || '') !== htmlCode.value) {
                htmlCode.value = val || '';
            }
            return;
        }

        if (editor.value && val !== editor.value.getHTML()) {
            editor.value.commands.setContent(val || '', false);
        }
    }
);

const toggleCodeMode = () => {
    if (!isCodeMode.value) {
        htmlCode.value = editor.value ? editor.value.getHTML() : (props.modelValue || '');
        isCodeMode.value = true;
    } else {
        if (editor.value) {
            editor.value.commands.setContent(htmlCode.value || '', false);
        }
        emit('update:modelValue', htmlCode.value);
        isCodeMode.value = false;
    }
};

const onCodeInput = () => {
    emit('update:modelValue', htmlCode.value);
};

onBeforeUnmount(() => {
    editor.value?.destroy();
});

const setLink = () => {
    const previousUrl = editor.value.getAttributes('link').href;
    const url = window.prompt('Enter URL', previousUrl || 'https://');
    if (url === null) return;
    if (url === '') {
        editor.value.chain().focus().extendMarkRange('link').unsetLink().run();
        return;
    }
    editor.value.chain().focus().extendMarkRange('link').setLink({ href: url }).run();
};

const addImage = () => {
    const url = window.prompt('Enter image URL');
    if (url) {
        editor.value.chain().focus().setImage({ src: url }).run();
    }
};

const imageInput = ref(null);
const uploadingImage = ref(false);
const uploadError = ref('');

const triggerImageUpload = () => {
    uploadError.value = '';
    imageInput.value?.click();
};

const handleImageUpload = async (event) => {
    const file = event.target.files?.[0];
    if (!file) return;

    const formData = new FormData();
    formData.append('image', file);

    uploadingImage.value = true;
    uploadError.value = '';

    try {
        const { data } = await window.axios.post('/admin/media/upload', formData, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });
        if (data?.url) {
            if (isCodeMode.value) {
                const imgTag = `<img src="${data.url}" alt="" class="rounded-lg max-w-full h-auto my-4" />`;
                htmlCode.value = htmlCode.value ? `${htmlCode.value}\n${imgTag}` : imgTag;
                emit('update:modelValue', htmlCode.value);
            } else {
                editor.value.chain().focus().setImage({ src: data.url }).run();
            }
        }
    } catch (err) {
        uploadError.value = err?.response?.data?.message || 'Image upload failed.';
    } finally {
        uploadingImage.value = false;
        event.target.value = '';
    }
};
</script>

<template>
    <div v-if="editor" class="border border-gray-300 rounded-lg bg-white overflow-hidden">
        <div class="flex flex-wrap items-center gap-1 p-2 bg-gray-50 border-b border-gray-200">
            <div class="flex flex-wrap items-center gap-1" :class="{ 'opacity-40 pointer-events-none': isCodeMode }">
            <button
                type="button"
                @click="editor.chain().focus().toggleBold().run()"
                :class="editor.isActive('bold') ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200/60'"
                class="p-1.5 rounded"
                title="Bold"
            >
                <Bold class="w-4 h-4" />
            </button>
            <button
                type="button"
                @click="editor.chain().focus().toggleItalic().run()"
                :class="editor.isActive('italic') ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200/60'"
                class="p-1.5 rounded"
                title="Italic"
            >
                <Italic class="w-4 h-4" />
            </button>
            <button
                type="button"
                @click="editor.chain().focus().toggleStrike().run()"
                :class="editor.isActive('strike') ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200/60'"
                class="p-1.5 rounded"
                title="Strikethrough"
            >
                <Strikethrough class="w-4 h-4" />
            </button>

            <span class="w-px h-5 bg-gray-300 mx-1" />

            <button
                type="button"
                @click="editor.chain().focus().toggleHeading({ level: 2 }).run()"
                :class="editor.isActive('heading', { level: 2 }) ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200/60'"
                class="p-1.5 rounded"
                title="Heading 2"
            >
                <Heading2 class="w-4 h-4" />
            </button>
            <button
                type="button"
                @click="editor.chain().focus().toggleHeading({ level: 3 }).run()"
                :class="editor.isActive('heading', { level: 3 }) ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200/60'"
                class="p-1.5 rounded"
                title="Heading 3"
            >
                <Heading3 class="w-4 h-4" />
            </button>

            <span class="w-px h-5 bg-gray-300 mx-1" />

            <button
                type="button"
                @click="editor.chain().focus().toggleBulletList().run()"
                :class="editor.isActive('bulletList') ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200/60'"
                class="p-1.5 rounded"
                title="Bullet List"
            >
                <List class="w-4 h-4" />
            </button>
            <button
                type="button"
                @click="editor.chain().focus().toggleOrderedList().run()"
                :class="editor.isActive('orderedList') ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200/60'"
                class="p-1.5 rounded"
                title="Ordered List"
            >
                <ListOrdered class="w-4 h-4" />
            </button>
            <button
                type="button"
                @click="editor.chain().focus().toggleBlockquote().run()"
                :class="editor.isActive('blockquote') ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200/60'"
                class="p-1.5 rounded"
                title="Blockquote"
            >
                <Quote class="w-4 h-4" />
            </button>

            <span class="w-px h-5 bg-gray-300 mx-1" />

            <button
                type="button"
                @click="setLink"
                :class="editor.isActive('link') ? 'bg-gray-200 text-gray-900' : 'text-gray-600 hover:bg-gray-200/60'"
                class="p-1.5 rounded"
                title="Link"
            >
                <LinkIcon class="w-4 h-4" />
            </button>
            <button
                type="button"
                @click="addImage"
                class="p-1.5 rounded text-gray-600 hover:bg-gray-200/60"
                title="Insert Image URL"
            >
                <ImageIcon class="w-4 h-4" />
            </button>

            <span class="w-px h-5 bg-gray-300 mx-1" />

            <button
                type="button"
                @click="editor.chain().focus().undo().run()"
                :disabled="!editor.can().undo()"
                class="p-1.5 rounded text-gray-600 hover:bg-gray-200/60 disabled:opacity-40"
                title="Undo"
            >
                <Undo class="w-4 h-4" />
            </button>
            <button
                type="button"
                @click="editor.chain().focus().redo().run()"
                :disabled="!editor.can().redo()"
                class="p-1.5 rounded text-gray-600 hover:bg-gray-200/60 disabled:opacity-40"
                title="Redo"
            >
                <Redo class="w-4 h-4" />
            </button>
            </div>

            <button
                type="button"
                @click="triggerImageUpload"
                :disabled="uploadingImage"
                class="p-1.5 rounded text-gray-600 hover:bg-gray-200/60 disabled:opacity-40 flex items-center gap-1 text-xs"
                title="Upload Image"
            >
                <Upload class="w-4 h-4" />
                <span v-if="uploadingImage">Uploading...</span>
            </button>
            <input
                ref="imageInput"
                type="file"
                accept="image/*"
                class="hidden"
                @change="handleImageUpload"
            />

            <button
                type="button"
                @click="toggleCodeMode"
                :class="
                    isCodeMode
                        ? 'bg-slate-900 text-white'
                        : 'text-gray-700 bg-white border border-gray-300 hover:bg-gray-100'
                "
                class="ml-auto inline-flex items-center gap-1.5 px-2.5 py-1 rounded text-xs font-semibold transition-colors"
                :title="isCodeMode ? 'Switch to Visual Editor' : 'Edit HTML Code'"
            >
                <Eye v-if="isCodeMode" class="w-3.5 h-3.5" />
                <Code2 v-else class="w-3.5 h-3.5" />
                <span>{{ isCodeMode ? 'Visual' : 'HTML Code' }}</span>
            </button>
        </div>

        <p v-if="uploadError" class="px-3 py-1.5 text-xs text-rose-600 bg-rose-50 border-b border-rose-100">
            {{ uploadError }}
        </p>

        <textarea
            v-if="isCodeMode"
            v-model="htmlCode"
            @input="onCodeInput"
            spellcheck="false"
            class="w-full min-h-[320px] p-4 font-mono text-xs sm:text-sm bg-slate-950 text-slate-100 border-0 focus:ring-0 focus:outline-none resize-y leading-relaxed block"
            placeholder="<p>Write or paste HTML code here...</p>"
        />
        <EditorContent v-else :editor="editor" />
    </div>
</template>
