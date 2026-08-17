<template>
    <div class="flex justify-between mb-4">
        <el-button :loading="loading" @click="save">Сохранить</el-button>
        <div class="" v-if="!group">
            <Drawer title="Внешний вид" button="Внешний вид">
                <template #body>
                    <AppearanceForm/>
                </template>
            </Drawer>
            <Drawer title="Команды" button="Команды">
                <template #body>
                    <CommandComponent/>
                </template>
            </Drawer>
            <Drawer v-if="envArray" title="Настройка .env" button="Настройка .env">
                <template #body>
                    <EnvForm :env-array="envArray" />
                </template>
            </Drawer>
        </div>
    </div>
    <el-card v-loading="loading">

        <el-tabs>
            <el-form label-position="left" label-width="auto" :scroll-to-error="true">
                <el-tab-pane v-for="(container,key,index) in formElementContainers.data" :label="container.name">
                    <template v-for="(element,indexElement) in container.formElements">
                        <form-item :label="element.config.labelName" :errors="errors[element['name']]">
                            <el-input v-if="element.config.element === 'input'"
                                      v-model="formElementContainers.data[key].formElements[indexElement].value"></el-input>
                            <el-input type="textarea" v-else-if="element.config.element === 'textarea'"
                                      :rows="8"
                                      v-model="formElementContainers.data[key].formElements[indexElement].value"></el-input>
                            <el-input v-else-if="element.config.element === 'textarea'"
                                      v-model="formElementContainers.data[key].formElements[indexElement].value"></el-input>
                            <el-checkbox v-else-if="element.config.element === 'checkbox'"
                                         v-model="formElementContainers.data[key].formElements[indexElement].value"></el-checkbox>
                            <el-select v-else-if="element.config.element === 'select'"
                                       :placeholder="element.config.labelName"
                                       v-model="formElementContainers.data[key].formElements[indexElement].value">
                                <el-option v-for="item in element.config.data"
                                           :key="item.key"
                                           :label="item.value"
                                           :value="item.key"></el-option>
                            </el-select>
                            <v-editor v-else-if="element.config.element === 'editor'"
                                    v-model="formElementContainers.data[key].formElements[indexElement].value"/>
                            <el-card v-else-if="element.config.element === 'image'" class="mb-3" body-class="p-2" header="Превью">
                                <v-upload-image
                                    v-model="formElementContainers.data[key].formElements[indexElement].value"
                                    :model_type="element.config.model"
                                    group="settings"
                                    :show_download="isAdminSettingsPage"
                                    :prefix="formElementContainers.data[key].formElements[indexElement].config.prefix"
                                />
                            </el-card>
                        </form-item>
                    </template>
                </el-tab-pane>
            </el-form>
        </el-tabs>
    </el-card>
</template>

<script>
import MainLayout from "../../../Layouts/MainLayout.vue";
import AppearanceForm from "./AppearanceForm.vue";
import CommandComponent from "./CommandComponent.vue";
import EnvForm from "./EnvForm.vue";
import VEditor from "../../../components/UI/Form/VEditor.vue";
import FormItem from "../../../components/UI/Form/FormItem.vue";
import Drawer from "../../../components/UI/Feedback/Drawer.vue";
import HandleErrorsMixin from "../../../Shared/Mixins/HandleErrorsMixin";
import {ElNotification} from "element-plus";
import VUploadImage from "../../../components/UI/Form/VUploadImage.vue";

export default {
    name: "Index",
    layout: MainLayout,
    components: {
        VUploadImage,
        Drawer,
        FormItem,
        VEditor,
        CommandComponent,
        AppearanceForm,
        EnvForm
    },
    mixins: [HandleErrorsMixin],
    props: {
        group: null,
        formElementContainers: {
            type: Object,
            default: {},
        },
        envArray: null,
        image: null
    },
    data() {
        return {
            loading: false,
            imagePreview: {}
        }
    },
    computed: {
        currentPath() {
            // Проверяем, что window существует
            if (typeof window !== 'undefined') {
                return window.location.pathname;
            }
            return '';
        },

        isAdminSettingsPage() {
            if (typeof window !== 'undefined') {
                return window.location.pathname.includes('/admin/settings');
            }
            return false;
        }
    },
    mounted() {
        this.prepareImagePreview()
    },
    methods: {
        prepareImagePreview() {
            console.log('Image prop:', this.image)

            // Set initial values from image prop
            if (this.image) {
                for (const key in this.image) {
                    const item = this.image[key]
                    console.log(`Processing image key: ${key}, item:`, item)
                    if (item && item.data) {
                        // Find the corresponding form element and set its value
                        for (let containerKey in this.formElementContainers.data) {
                            const container = this.formElementContainers.data[containerKey]
                            for (let elementKey in container.formElements) {
                                const element = container.formElements[elementKey]
                                if (element.config.element === 'image' && element.config.prefix === key) {
                                    console.log(`Found matching element for prefix ${key}, setting value:`, item.data)
                                    element.value = item.data
                                }
                            }
                        }
                    }
                }
            }

            // Initialize image preview and try to load by prefix
            for (let key in this.formElementContainers.data) {
                const container = this.formElementContainers.data[key]
                for (let elementKey in container.formElements) {
                    const element = container.formElements[elementKey]
                    if (element.config.element === 'image') {
                        if (!element.value) {
                            // Try to load image by prefix
                            this.loadImageByPrefix(element.config.prefix, element)
                        }
                    }
                }
            }
        },
        loadImageByPrefix(prefix, element) {
            axios.get(route('admin.storage.image.by-prefix', {prefix: prefix})).then(response => {
                if (response.data.data) {
                    element.value = response.data.data
                    console.log(`Loaded image by prefix ${prefix}:`, response.data.data)
                }
            }).catch(error => {
                console.log(`No image found for prefix ${prefix}`)
                element.value = null
            })
        },
        async dataForSave() {
            let data = {}

            for (let index in this.formElementContainers.data) {
                for (let elementIndex in this.formElementContainers.data[index].formElements) {
                    let element = this.formElementContainers.data[index].formElements[elementIndex]
                    let value = element.value

                    if (value !== null && typeof value === 'object') {
                        value = JSON.stringify(value)
                    }
                    data[element.name] = value
                }
            }

            return data
        },
        save() {
            this.errors = []
            this.loading = true
            this.dataForSave().then((data) => {
                axios.post(route('admin.settings.save', this.group), data).then((response) => {
                    ElNotification({
                        title: 'Система',
                        message: 'Настройки успешно сохранены',
                        type: 'success',
                        position: 'bottom-right',
                    })
                }).catch((errors) => {
                    this.handleErrors(errors)
                }).finally(() => {
                    this.loading = false
                })
            })
        }
    },
}
</script>

<style scoped>

</style>
