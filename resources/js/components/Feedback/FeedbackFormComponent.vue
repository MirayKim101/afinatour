<template>

    <div class="top__content">
        <div class="top__content-heading">
            <h2 class="title">
                Остались вопросы? Запланируем тур под Вас!
            </h2>
            <span class="tooltip" type="button">Оставить заявку </span>
        </div>

        <div class="top__content-wrapper">
            <div class="completed" v-if="completed">
                Данные успешно отправлены, наш менеджер свяжется с вами в ближайшее время.

            </div>
            <form v-else @submit.prevent="store" class="form">
                <div class="form__top">
                    <h3 class="form__top-title">
                        Расскажите про то, как видите свой будущий отдых, и мы подберем для вас самый комфортный,
                        запоминающийся и интересный отдых
                    </h3>
                    <div class="form__top-fields">
                        <InputField
                            name="name"
                            placeholder="Ваше имя*"
                            v-model="form.name"
                            :errors="errors['name']"/>
                        <PhoneField
                            name="phone"
                            placeholder="Телефон для связи*"
                            v-model="form.phone"
                            :errors="errors['phone']"/>
                        <InputField
                            name="email"
                            placeholder="Почта*"
                            v-model="form.email"
                            :errors="errors['email']"/>
                        <TextField
                            name="message"
                            placeholder="Оставьте свои пожелания к отдыху"
                            v-model="form.message"
                            :errors="errors['message']"/>

                    </div>
                </div>
                <div class="form__bottom">
                    <div class="licenses" v-if="personalPolicyLink">
                        <input  v-model="form.policy" type="checkbox" id="licenses__checkbox">
                        <label for="licenses__checkbox">
                            Нажимая кнопку оставить заявку, я подтверждаю согласие на <a :href="personalPolicyLink">обработку
                            персональных данных</a>
                        </label>
                    </div>
                    <button :disabled="!form.policy" class="submit">
                        Оставить заявку на отдых
                    </button>
                </div>
            </form>
            <div class="contacts">
                <div class="contacts__heading">
                    <h3>
                        Спросите нашего агента в социальных сетях
                    </h3>
                    <p>
                        Если не хотите ждать, то можете написать в наши социальные сети или спросить по номеру телефона
                    </p>
                </div>

                <div class="contacts__info">
                    <a class="contacts__info-phone" :href="`tel:${phone}`" v-if="phone">
                        {{ phone }}
                    </a>

                    <div class="contacts__info-socials">
                        <a :href="max" v-if="max">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32"
                                 fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                      d="M16.2743 28.7271C13.7619 28.7271 12.5944 28.3588 10.565 26.8854C9.28134 28.543 5.2164 29.8383 5.03914 27.6221C5.03914 25.9583 4.67238 24.5525 4.25671 23.0177C3.76159 21.1268 3.19922 19.021 3.19922 15.9698C3.19922 8.68253 9.15297 3.2002 16.207 3.2002C23.2672 3.2002 28.7991 8.95266 28.7991 16.0373C28.8228 23.0125 23.2191 28.6899 16.2743 28.7271ZM16.3782 9.49905C12.9428 9.32102 10.2655 11.7092 9.67255 15.4541C9.18354 18.5544 10.0515 22.3301 10.7912 22.5265C11.1457 22.6125 12.0382 21.888 12.5944 21.3294C13.5142 21.9675 14.5853 22.3508 15.6997 22.4406C19.2592 22.6125 22.3007 19.8909 22.5398 16.3197C22.6789 12.7411 19.9382 9.70999 16.3782 9.50519L16.3782 9.49905Z"
                                      fill="#FAFAFA"/>
                            </svg>
                        </a>
                        <a :href="telegram" v-if="telegram">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32"
                                 fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd"
                                      d="M25.9822 4.95305C26.3166 4.81736 26.6826 4.77056 27.0422 4.81752C27.4017 4.86449 27.7417 5.0035 28.0266 5.22008C28.3115 5.43667 28.531 5.72291 28.6622 6.04902C28.7934 6.37513 28.8316 6.72919 28.7727 7.07434L25.7034 25.0218C25.4056 26.753 23.4352 27.7458 21.7882 26.8834C20.4106 26.162 18.3643 25.0505 16.5238 23.8907C15.6036 23.3101 12.7846 21.4511 13.1311 20.1282C13.4288 18.9971 18.1654 14.7467 20.872 12.2197C21.9344 11.2269 21.4499 10.6542 20.1954 11.5674C17.08 13.8348 12.0782 17.2829 10.4244 18.2535C8.96556 19.1093 8.20499 19.2554 7.29556 19.1093C5.6364 18.8432 4.09768 18.4309 2.8418 17.9286C1.14474 17.2502 1.2273 15.0011 2.84045 14.3462L25.9822 4.95305Z"
                                      fill="#FAFAFA"/>
                            </svg>
                        </a>
                        <a :href="`mailto:${emailPublic}`" v-if="emailPublic">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32"
                                 fill="none">
                                <path
                                    d="M26.2392 4.7998H5.75922C4.35122 4.7998 3.19922 5.9698 3.19922 7.3998V22.9998C3.19922 24.4298 4.35122 25.5998 5.75922 25.5998H26.2392C27.6472 25.5998 28.7992 24.4298 28.7992 22.9998V7.3998C28.7992 5.9698 27.6472 4.7998 26.2392 4.7998ZM25.7272 10.3248L17.356 15.6418C16.524 16.1748 15.4744 16.1748 14.6424 15.6418L6.27122 10.3248C6.14287 10.2516 6.03047 10.1528 5.94084 10.0342C5.8512 9.91563 5.78618 9.77982 5.74972 9.63499C5.71325 9.49016 5.7061 9.33932 5.7287 9.1916C5.7513 9.04389 5.80317 8.90236 5.88118 8.7756C5.95919 8.64883 6.06171 8.53946 6.18255 8.4541C6.30338 8.36874 6.44001 8.30917 6.58417 8.27899C6.72833 8.24882 6.87702 8.24866 7.02124 8.27854C7.16546 8.30841 7.30221 8.3677 7.42322 8.4528L15.9992 13.8998L24.5752 8.4528C24.6962 8.3677 24.833 8.30841 24.9772 8.27854C25.1214 8.24866 25.2701 8.24882 25.4143 8.27899C25.5584 8.30917 25.6951 8.36874 25.8159 8.4541C25.9367 8.53946 26.0392 8.64883 26.1173 8.7756C26.1953 8.90236 26.2471 9.04389 26.2697 9.1916C26.2923 9.33932 26.2852 9.49016 26.2487 9.63499C26.2123 9.77982 26.1472 9.91563 26.0576 10.0342C25.968 10.1528 25.8556 10.2516 25.7272 10.3248Z"
                                    fill="#FAFAFA"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>


    </div>

    <div class="loader-frame" v-if="loading">
        <div class="loader"></div>
    </div>

</template>

<script>
import InputField from "../Ui/Form/InputField.vue";
import PhoneField from "../Ui/Form/PhoneField.vue";
import FeedbackMixin from "../../Share/Mixins/FeedbackMixin";
import TextField from "@/components/Ui/Form/TextField.vue";

export default {
    name: "FeedbackFormComponent",
    components: {InputField, PhoneField, TextField},
    mixins: [FeedbackMixin],
    props: {
        personalPolicyLink: null,
        phone: null,
        max: null,
        telegram: null,
        emailPublic: null,
    },
    data() {
        return {
            name: 'callback',
            form: {
                name: null,
                email: null,
                message: null,
                phone: null,
                policy: false,
            }
        }
    },


}
</script>

<style scoped>

</style>
