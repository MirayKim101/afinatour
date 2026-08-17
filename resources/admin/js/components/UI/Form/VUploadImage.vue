<template>
    <div class="relative" v-loading="loading">
        <img :src="getPreview" alt="" class="max-w-full preview">
        <div class="flex absolute top-0 start-0 m-1 rounded rounded-2">
            <el-space>
                <v-edit-image v-if="modelValue" :image="getFullImage" @update="changeImage"
                              :circle="false" button-text="Изменить"/>
                <!-- Кнопка загрузки: показываем если нет изображения И не на странице services -->
                <el-button
                    v-if="!modelValue && !isServicesPage"
                    :loading="loading"
                    size="small"
                    type="primary"
                    @click="file.click()">
                    <Icon icon="material-symbols:cloud-upload" class="me-1"/>
                    Загрузить
                </el-button>
                <el-button v-if="modelValue" size="small" :loading="loading" type="danger" @click="deleteImage">
                    <Icon icon="material-symbols:delete-rounded" class="me-1"/>
                    Удалить
                </el-button>
            </el-space>
            <input @change="uploadPreview" type="file" class="hidden" ref="file">
        </div>
    </div>
</template>

<script>
import {ElMessage} from "element-plus";
import VEditImage from "../Other/VEditImage.vue";

export default {
    name: "VUploadImage",
    components: {VEditImage},
    props: {
        uploadUrl: String,
        modelValue: null,
        group: {
            type: String,
            default: 'main',
        },
        model_type: null,
        model_id: null,
        prefix: null,
        show_download: null
    },
    data() {
        return {
            loading: false,
            file: null,
        }
    },
    mounted() {
        this.file = this.$refs.file
        console.log('isServicesPage:', this.isServicesPage); // Проверка
    },
    computed: {
        // Проверяем, находимся ли на странице services
        isServicesPage() {
            return window.location.href.includes('/admin/settings/services');
        },
        getPreview() {
            if (!this.modelValue) return '/images/no_image.png';

            // Если на странице services, используем preview1
            if (this.isServicesPage) {
                return this.modelValue.preview1 || '/images/no_image.png';
            }
            return this.modelValue.preview || '/images/no_image.png';
        },
        getFullImage() {
            if (!this.modelValue) return null;

            // Если на странице services, используем full1
            if (this.isServicesPage) {
                return this.modelValue.full1 || null;
            }
            return this.modelValue.full || null;
        },
        url() {
            return this.uploadUrl ?? route('admin.storage.image.upload');
        },
    },
    methods: {
        uploadPreview(event) {
            this.loading = true
            axios.post(this.url, {
                imageable_type: this.model_type,
                imageable_id: this.model_id,
                group: this.group,
                image: event.target.files[0],
                prefix: this.prefix
            }, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            }).then((response) => {
                ElMessage.success('Изображение загружено')
                this.$emit('update:modelValue', response.data.data);
            }).catch((error) => {
                console.error(error);
                ElMessage.error('Произошла ошибка при загрузке')
            }).finally(() => {
                if (this.$refs.file) {
                    this.$refs.file.value = null;
                }
                this.loading = false;
            })
        },
        changeImage(image) {
            this.$emit('update:modelValue', image);
        },
        deleteImage() {
            if (!this.modelValue?.id) {
                ElMessage.warning('Изображение не найдено');
                return;
            }

            axios.delete(route('admin.storage.image.delete', this.modelValue.id)).then(() => {
                ElMessage.success('Изображение удалено');
                this.$emit('update:modelValue', null);
            }).catch((error) => {
                console.error(error);
                ElMessage.error('Произошла ошибка при удалении')
            })
        }
    }
}
</script>

<style scoped>
.preview {
    aspect-ratio: 10/7;
    object-fit: cover;
}
</style>
