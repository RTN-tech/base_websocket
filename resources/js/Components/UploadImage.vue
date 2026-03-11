<template>
    <a-card id="image-upload" :class="default_image ? 'mt-4 !flex !justify-center !items-center !rounded-full pt-1 !max-w-64 !max-h-64 mx-auto px-0 py-0 relative w-full shadow-md' : 'rounded-none' " >
        <template #cover>
            <div class="relative">
                <a-image
                    width="250px"
                    height="250px"
                    :src="image"
                    :preview="false"
                    :class="default_image ? 'object-fill !rounded-full' : '' "
                    :fallback="default_image ? (logo ?? '/img/profil.png') : '/img/picture.png'"/>

                <a-upload
                    :multiple="false"
                    accept="image/png, image/jpeg"
                    list-type="picture"
                    :maxCount="1"
                    :show-upload-list="false"
                    :before-upload="beforeUpload"
                    class="absolute bottom-4 right-0 m-2"
                >
                    <a-button type="link" class="rounded-full bg-[#DB1A24] hover:bg-[#e51620] transition duration-300 p-3 shadow-md shadow-gray-400 flex items-center justify-center  !w-12 !h-12">
                        <div class="text-white ">
                            <font-awesome-icon class="text-xl" icon="fa-solid fa-camera-retro"/>
                        </div>
                    </a-button>

                </a-upload>
            </div>
        </template>
        <!--        <template #actions>-->
        <!--        </template>-->
    </a-card>
</template>

<script setup>

import {ref, watch, defineEmits} from "vue";

const emit = defineEmits('onChange')
const props = defineProps({
    logo: {
        logo: String,
    },
    url: {
        type: String,
        default: ''
    },
    size: {
        type: Number,
        default: 100
    },
    color: {
        type: String,
        default: 'gray'
    },
    icon: {
        logo: String,
        default: 'fa-circle-dot'
    },
    default_image: {
        type: Boolean,
        default: true
    },
})
const image = ref(props.url ?? '')

watch(props, (newValue) => {
    image.value = newValue.url ?? ''
})

function getBase64(img, callback) {
    const reader = new FileReader();
    reader.addEventListener('load', () => callback(reader.result));
    reader.readAsDataURL(img);
}

const beforeUpload = file => {
    getBase64(file, (base64) => {
        image.value = base64
        emit('onChange', file)
    });
    return false;
};

const onRemove = () => {
    image.value = props.url ?? ''
    emit('onChange', null)
}

</script>

<style>

#image-upload .ant-image {
    @apply !rounded-t-md overflow-hidden;
}

#image-upload .ant-card-actions {
    @apply py-1;
}

#image-upload .ant-card-actions li {
    @apply my-0;
}

#image-upload .ant-card-actions li > span {
    @apply cursor-default;
}

</style>
