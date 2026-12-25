<script setup>
import { useEditor, EditorContent } from '@tiptap/vue-3';
import StarterKit from '@tiptap/starter-kit';
import Link from '@tiptap/extension-link';
import Image from '@tiptap/extension-image';
import Placeholder from '@tiptap/extension-placeholder';
import { watch, onBeforeUnmount } from 'vue';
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
        StarterKit,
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

watch(
    () => props.modelValue,
    (val) => {
        if (editor.value && val !== editor.value.getHTML()) {
            editor.value.commands.setContent(val || '', false);
        }
    }
);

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
</script>

<template>
    <div v-if="editor" class="border border-gray-300 rounded-lg bg-white overflow-hidden">
        <div class="flex flex-wrap items-center gap-1 p-2 bg-gray-50 border-b border-gray-200">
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

        <EditorContent :editor="editor" />
    </div>
</template>
