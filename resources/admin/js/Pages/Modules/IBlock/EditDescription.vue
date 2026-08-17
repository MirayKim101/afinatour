<template>
    <el-button @click="modal = true" type="primary">
        Редактировать описание инфо-блока
    </el-button>

    <el-dialog v-model="modal" title="Изменить описание инфо-блока" :append-to-body="true">
        <el-form label-position="top">
            <form-item label="Название">
                <el-input v-model="title" :errors="errors['title']"/>
            </form-item>
            <form-item label="Описание">
                <v-editor v-model="description" :errors="errors['description']"/>
            </form-item>
            <v-upload-image v-model="currentImage"
                            :model_type="modelType"
                            :model_id="iblock.id"
                            group="preview"
            ></v-upload-image>
            <el-button @click="update" type="primary" :loading="loading">Сохранить</el-button>
        </el-form>
    </el-dialog>
</template>

<script>
import HandleErrorsMixin from "../../../Shared/Mixins/HandleErrorsMixin";
import FormItem from "../../../components/UI/Form/FormItem.vue";
import {ElNotification} from "element-plus";
import VEditor from "../../../components/UI/Form/VEditor.vue";
import VUploadImage from "../../../components/UI/Form/VUploadImage.vue";

export default {
    name: "EditDescription",
    mixins: [HandleErrorsMixin],
    components: { VEditor, FormItem, VUploadImage },
    props: {
        iblock: {
            type: Object,
            required: true,
        }
    },
    data() {
        return {
            loading: false,
            modal: false,
            title: null,
            description: null,
            currentImage: null,
            modelType: 'Modules\\InfoBlocks\\App\\Models\\InfoBlock',
        }
    },
    mounted() {
        this.title = this.iblock.title
        this.description = this.iblock.description

        if (this.iblock.image && this.iblock.image.preview) {
            this.currentImage = this.iblock.image
        }
    },
    methods: {
        update() {
            this.loading = true
            this.errors = {}
            axios.patch('/admin/iblock/updateForUser/' + this.iblock.id, {
                description: this.description,
                title: this.title,
            }).then((response) => {
                this.$page.props.seo.title = this.title
                ElNotification.success({message: 'Данные сохранены', position: 'bottom-right'})
                this.modal = false
            }).catch((error) => {
                this.handleErrors(error)
            }).finally(() => {
                this.loading = false
            })
        },
    },
}
</script>
