<template>
    <div class="main container-fluid vh-100">
        <div class="row">
            <div class="col-md-6 mx-auto">
            <div v-if="currentPage===1">
                <div class="row">
                    <div class="col-12">
                        <h3 class="text-white">เลือกกระทง</h3>
                    </div>

            </div>
            <div class="row">
                <div v-for="krathong in krathongs" class="col-6 mb-4">
                    <div 
                    class="card p-3" 
                    :class="{'border-primary border-3':krathong.id===selectedKrathong?.id}"
                    @click="selectKrathong(krathong)"
                    >
                        <img :src="`/images/${krathong.img}`" class="card-img-top">
                    </div>
                </div>
            </div>
        </div>
            <div v-if="currentPage===2">
                <div class="row">
                    <div class="col-12 mb-3">
                        <h3 class="text-white">ความหมายของกระทง</h3>
                        <div class="card p-3">
                            <p>{{ selectedKrathong.detail }}</p>
                        </div>

                    </div>

                </div>
            </div>
            <div v-if="currentPage===3">
                <div class="row">
                    <div class="col-12 mb-3">
                        <h3 class="text-white">คำอธิษฐาน</h3>
                        <div class="card p-3">
                            <textarea class="form-control" v-model="form.message"></textarea>
                            <span v-if="errors.message" class="text-danger mt-2">{{errors.message}}</span>
                        </div>

                    </div>

                </div>
            </div>
        <div>
            <button class="btn btn-light me-2" v-if="currentPage !== 1" @click="prevPage()">ย้อนกลับ</button>
            <button class="btn btn-light" v-if="currentPage !== totalPages" @click="nextPage()" :disabled="!selectedKrathong">ถัดไป</button>
            <button 
            class="btn btn-light" 
            v-if="currentPage===totalPages" 
            @click="submitForm()"
            :disabled="formprocessing"
            >
            {{form.processing ? '...':'ลอยกระทง'}}
            </button>

        </div>
        </div>
        

        </div>
        
    </div>

</template>
<script setup>
    import { ref,h, render, onMounted} from "vue"
    import {useForm} from '@inertiajs/vue3'

    const props = defineProps({
        krathongs: {
            type: Array,
            default:()=>[]
        },
        errors:{
            type: Object,
            default:()=>[]
        }
    })

    const totalPages = ref(3)
    const currentPage = ref(1)
    const selectedKrathong = ref(null)
    const form = useForm({
        krathong_id:null,
        message:''
    })

    const selectKrathong = (krathong) =>{
        console.log(krathong)
        selectedKrathong.value = krathong
        form.krathong_id = krathong.id

    }

    const nextPage = () => {
        if(currentPage.value<totalPages.value)
        currentPage.value++
    }

    const prevPage = () => {
        if(currentPage.value>1)
        currentPage.value--
    }

    const submitForm = () => {
        form.post('/api/post')

    }

</script>