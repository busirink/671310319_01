<template>
    <div class="vh-1oo">
        <Header />

        <div class="container-fluid">
            <div class="row">
                <SidebarMenu />
                <div class="col-md-9 col-lg-10 p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2>Krathong new</h2>
                        <a href="/admin/krathong" class="btn btn-primary">กลับ</a>
                    </div>
                    <form>
                        <div class="mb-3">
                            <label for="name" class="form-label">ชื่อ</label>
                            <input type="text" class="form-control" id="name" v-model="form.name">
                            <span v-if="errors.name" class="text-danger mt-2">{{ errors.name }}</span>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">รายละเอียด</label>
                            <textarea name="detail" class="form-control" v-model="form.detail"></textarea>
                            <span v-if="errors.detail" class="text-danger mt-2">{{ errors.detail }}</span>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">รายละเอียด</label>
                            <input type="file" 
                                class="form-upload form-control"
                                @change="handleFilechange"
                                accept="image/*"
                            >
                            <div v-if="imgPreview" >
                                <img :src="imgPreview" width="200">
                            </div>
                            <span v-if="errors.img" class="text-danger mt-2">{{ errors.img }}</span>
                        </div>
                        <button class="btn btn-lg btn-primary " type="button"
            @click="submitForm()"
            :disabled="form.processing"
            >
            {{form.processing ? 'กำลังบันทึก...':'บันทึก'}}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
// import { ref } from 'vue';
import Header from '../../Components/Header.vue';
import SidebarMenu from '../../Components/SidebarMenu.vue';
import { ref, h, render, onMounted, computed } from "vue"
import { useForm } from '@inertiajs/vue3'
const props = defineProps({
    errors:{
            type: Object,
            default:()=>[]
        },
        krathong:{
            type:Object,
            default:null
        }
})
    const isEdit = computed(()=> !!props.krathong) 
    //props.Krathong = null isEdit จะได้ค่า false | props.Krathong != null true
    // isEdit === true

    onMounted(()=>{
        if(isEdit.value) {
            form.name = props.krathong.name
            form.detail = props.krathong.detail
            imgPreview.value =  `/images/${props.krathong.img}`
        }
    })
    const imgPreview = ref(null)
    

    const form = useForm({
        name:'',
        detail:'',
        img:null,
        _method:'POST'
    })

    const handleFilechange = (event) => {
        const file = event.target.files[0]
        if(file){
            imgPreview.value = URL.createObjectURL(file)
            form.img = file
        }

    }

    const submitForm = ()=> {
        const url = isEdit.value? `/admin/krathong/${props.krathong.id}/update`:'/admin/krathong/store'
        form.post(url,{
            onSuccess:()=>{
                form.reset()
                imgPreview.value = null
            }
        })
    
    }
 </script>