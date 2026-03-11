<template>
  <div class="text-editor-wrapper">
    <div v-if="label" class="mb-2">
      <label class="block text-sm font-semibold text-gray-700">
        {{ label }}
        <span v-if="required" class="text-red-500 ml-1">*</span>
      </label>
    </div>

    <div class="editor-container border border-gray-300 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
      <Editor
          :id="id"
          v-model:model-value="editorValue"
          :init="editorConfig"
      />
    </div>

    <div v-if="hint" class="mt-2 text-xs text-gray-500">
      {{ hint }}
    </div>
  </div>
</template>

<script setup>
import 'tinymce/tinymce';
import 'tinymce/icons/default/icons';
import 'tinymce/themes/silver/theme';
import 'tinymce/models/dom/model';
import 'tinymce/plugins/lists/plugin';
import 'tinymce/plugins/link/plugin';
import 'tinymce/plugins/table/plugin';
import 'tinymce/plugins/wordcount/plugin';
import 'tinymce/plugins/advlist/plugin';
import 'tinymce/plugins/charmap/plugin';
import 'tinymce/plugins/emoticons/plugin';
import 'tinymce/plugins/emoticons/js/emojis';
import 'tinymce/plugins/searchreplace/plugin';
import 'tinymce/plugins/image/plugin';
import 'tinymce/plugins/media/plugin';
import 'tinymce/plugins/code/plugin';
import 'tinymce/plugins/codesample/plugin';
import 'tinymce/plugins/fullscreen/plugin';
import 'tinymce/skins/ui/oxide/skin.css';
import 'tinymce/skins/ui/oxide/content.css';

import Editor from '@tinymce/tinymce-vue';
import { defineModel, defineProps, computed } from 'vue';

// Props Definition
const props = defineProps({
  id: { type: String, default: () => 'editor-' + Math.random().toString(36).substr(2, 9) },
  label: { type: String, default: null },
  hint: { type: String, default: null },
  required: { type: Boolean, default: false },
  placeholder: { type: String, default: 'Enter your content here...' },
  height: { type: Number, default: 500 },
  readonly: { type: Boolean, default: false },
});

// Model Definition
const editorValue = defineModel('value');

// Image Upload Handler
const handleImageUpload = (blobInfo, success, failure) => {
  const url = URL.createObjectURL(blobInfo.blob());
  success(url);
};

// Editor Configuration
const editorConfig = computed(() => ({
  // License & Core Settings
  height: props.height, skin: false, content_css: false,

  // UI Settings
  menubar: true, toolbar_mode: 'sliding', toolbar_sticky: true, toolbar_sticky_offset: 0, statusbar: true, branding: false, promotion: false,

  // Content Settings
  readonly: props.readonly, placeholder: props.placeholder, browser_spellcheck: true,

  // Plugins
  plugins: ['advlist', 'lists', 'link', 'image', 'charmap', 'searchreplace', 'code', 'fullscreen', 'media', 'table', 'wordcount', 'emoticons', 'codesample'],

  // Toolbar Configuration
  toolbar: ['undo redo | formatselect | bold italic backcolor forecolor | alignleft aligncenter alignright alignjustify| bullist numlist outdent indent | removeformat | link image media codesample table | emoticons charmap | code | searchreplace | fullscreen'],

  // Font Settings
  font_formats: 'Andale Mono=andale mono,times; Arial=arial,helvetica,sans-serif; Arial Black=arial black,avant garde; Book Antiqua=book antiqua,palatino; Comic Sans MS=comic sans ms,sans-serif; Courier New=courier new,courier; Georgia=georgia,palatino; Helvetica=helvetica; Impact=impact,chicago; Symbol=symbol; Tahoma=tahoma,arial,helvetica,sans-serif; Terminal=terminal,monaco; Times New Roman=times new roman,times; Trebuchet MS=trebuchet ms,geneva; Verdana=verdana,geneva; Webdings=webdings; Wingdings=wingdings',
  fontsize_formats: '8px 10px 12px 14px 16px 18px 20px 24px 28px 32px 36px',

  // Style Formats
  style_formats: [
    { title: 'Headings', items: [{ title: 'Heading 1', format: 'h1' }, { title: 'Heading 2', format: 'h2' }, { title: 'Heading 3', format: 'h3' }, { title: 'Heading 4', format: 'h4' }, { title: 'Heading 5', format: 'h5' }, { title: 'Heading 6', format: 'h6' }] },
    { title: 'Inline', items: [{ title: 'Bold', icon: 'bold', format: 'bold' }, { title: 'Italic', icon: 'italic', format: 'italic' }, { title: 'Underline', icon: 'underline', format: 'underline' }] },
    { title: 'Blocks', items: [{ title: 'Paragraph', format: 'p' }, { title: 'Blockquote', format: 'blockquote' }, { title: 'Div', format: 'div' }, { title: 'Pre', format: 'pre' }] },
    { title: 'Alignment', items: [{ title: 'Left', icon: 'alignleft', format: 'alignleft' }, { title: 'Center', icon: 'aligncenter', format: 'aligncenter' }, { title: 'Right', icon: 'alignright', format: 'alignright' }, { title: 'Justify', icon: 'alignjustify', format: 'alignjustify' }] }
  ],

  // Image Settings
  image_advtab: true, image_uploadtab: true, images_upload_handler: handleImageUpload,

  // Table Settings
  table_default_attributes: { cellpadding: '10', border: '1' }, table_default_styles: { 'border-collapse': 'collapse', 'border': '1px solid #ccc' },

  // Code Sample Settings
  codesample_languages: [
    { text: 'HTML/XML', value: 'html' }, { text: 'JavaScript', value: 'javascript' }, { text: 'CSS', value: 'css' }, { text: 'PHP', value: 'php' }, { text: 'Ruby', value: 'ruby' }, { text: 'Python', value: 'python' }, { text: 'Java', value: 'java' }, { text: 'C', value: 'c' }, { text: 'C++', value: 'cpp' }, { text: 'C#', value: 'csharp' }, { text: 'SQL', value: 'sql' }
  ],

  // Format Settings
  formats: { strikethrough: { inline: 's' }, underline: { inline: 'u', remove: '_all' }, bold: { inline: 'strong', remove: '_all' }, italic: { inline: 'em', remove: '_all' }, forecolor: { inline: 'span', styles: { color: '%value' }, remove_similar: true }, backcolor: { inline: 'span', styles: { backgroundColor: '%value' }, remove_similar: true } },

  // Link Settings
  link_assume_external_targets: true, default_link_target: '_blank'
}));
</script>

<style scoped>
.text-editor-wrapper {
  width: 100%;
}

.editor-container {
  background: white;
  position: relative;
}

/* TinyMCE Custom Styling */
:deep(.tox) {
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif !important;
}

:deep(.tox-tinymce) {
  @apply !border !rounded-md
}

:deep(.tox-toolbar) {
  background: linear-gradient(to bottom, #f9fafb, #f3f4f6) !important;
  border-bottom: 1px solid #e5e7eb !important;
}

:deep(.tox-toolbar__group) {
  border-right: 1px solid #e5e7eb !important;
}

:deep(.tox .tox-tbtn) {
  color: #6b7280 !important;
  transition: all 0.2s ease !important;
}

:deep(.tox .tox-tbtn:hover:not(.tox-tbtn--disabled)) {
  background-color: #dbeafe !important;
  color: #1e40af !important;
}

:deep(.tox .tox-tbtn--active) {
  background-color: #3b82f6 !important;
  color: white !important;
}

:deep(.tox-editor-header) {
  background: #f9fafb !important;
}

:deep(.tox .tox-edit-area__iframe) {
  background-color: #ffffff !important;
}

:deep(.tox .tox-statusbar) {
  background: #f3f4f6 !important;
  border-top: 1px solid #e5e7eb !important;
  color: #6b7280 !important;
}

:deep(.tox .tox-menu) {
  background-color: white !important;
  border: 1px solid #e5e7eb !important;
  border-radius: 0.375rem !important;
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important;
}

:deep(.tox .tox-mbtn) {
  color: #374151 !important;
}

:deep(.tox .tox-mbtn:hover) {
  background-color: #f3f4f6 !important;
}

:deep(.tox .tox-collection__group) {
  border-top: 1px solid #e5e7eb !important;
}

/* Focus States */
:deep(.tox-tinymce:focus-within) {
  border-color: #3b82f6 !important;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
}

/* Responsive Design */
@media (max-width: 768px) {
  :deep(.tox-toolbar) {
    overflow-x: auto !important;
  }

  :deep(.tox .tox-toolbar__group) {
    flex-wrap: wrap !important;
  }
}
</style>