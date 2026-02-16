<template>
    <div class="d-flex align-items-center vh-100">
        <main class="form-login">
            <h1>Krathong Management</h1>
            <div class="form-floating mb-2">
                <input type="text"class="form-control"id="formEmail" v-model="form.email">
                <label for="formEmail">Email</label>
                <span class="text-danger" v-if="errors.email">{{errors.email}}</span>

            </div>
            <div class="form-floating mb-2">
                <input type="password"class="form-control"id="formPassword" v-model="form.password">
                <label for="formPassword">Password</label>
                <span class="text-danger" v-if="errors.password">{{errors.password}}</span>

            </div>
            <button class="btn btn-lg btn-primary w-100" type="button"
            @click="submitForm()"
            :disabled="form.processing"
            >
            {{form.processing ? 'กำลังเข้าสู่ระบบค่ะ...':'เข้าสู่ระบบ'}}</button>

        </main>
    </div>

</template>

<script setup>
    import { ref,h, render, onMounted} from "vue"
    import {useForm} from '@inertiajs/vue3'
    const props = defineProps({
        errors:{
            type: Object,
            default:()=>[]
        }
    })
    const form = useForm({
        email:'',
        password:''
    })

    const submitForm = () => {
        form.post('/admin/login')

    }


</script>

<style scoped>
    .form-login{
        width: 100%;
        max-width: 330px;
        padding: 15px;
        margin: auto;
    }


</style>