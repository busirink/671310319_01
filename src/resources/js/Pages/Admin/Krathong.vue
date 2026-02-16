<template>
    <div class="vh-100">
        <Header/>
        <div class="container-fluid">
            <div class="row">
                <SideBarMenu/>
                <div class="col-md-9 col-lg-10 p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2>Krathongs</h2>
                        <a href="/admin/krathong/create" class="btn btn-primary">เพิ่ม</a>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>รูป</th>
                                <th>รายละเอียด</th>
                                <th width="110"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="krathong in krathongs.data" :key="krathong.id">
                                <td>{{ krathong.id }}</td>
                                <td>
                                    <img :src="`/images/${krathong.img}`" width="100">
                                </td>
                                <td>{{krathong.detail}}</td>
                                <td>
                                    <a :href=" `/admin/krathong/${krathong.id}/edit`" class="btn btn-info btn-sm me-1">แก้ไข</a>
                                    <button @click="deleteKrathong(krathong.id)" type="button" class="btn btn-danger btn-sm ms-1">ลบ</button>
                                </td>
                            </tr>
                        </tbody>
                        <tbody></tbody>
                    </table>
                    <nav>
                        <ul class="pagination">
                            <li v-for="link in krathongs.links"
                            :key="link.label"
                            class="page-item" :class="{'active':link.active,'disabled':!link.url}">
                                <a v-if="link.url" :href="link.url" class="page-link" v-html="link.label"></a>
                                <span v-else class="page-link" v-html="link.label"></span>
                            </li>

                        </ul>
                    </nav>

                </div>
            </div>
        </div>

    </div>

</template>

<script setup>
    import Header from '../../Components/Header.vue';
    import SideBarMenu from '../../Components/SideBarMenu.vue';
    import { router } from '@inertiajs/vue3'
    defineProps({
        krathongs:Object
    })

    const deleteKrathong = (id)=> {
        if(confirm('ต้องการลบกระทงนี้หรือไม่?')){
            router.delete(`/admin/krathong/${id}`)
        }
    }
</script>