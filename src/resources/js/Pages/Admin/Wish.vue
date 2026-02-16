<template>
    <div class="vh-100">
        <Header/>
        <div class="container-fluid">
            <div class="row">
                <SideBarMenu/>
                <div class="col-md-9 col-lg-10 p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2>Wish</h2>
                    </div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>ข้อความ</th>
                                <th width="110"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="wish in wishes.data" :key="wish.id">
                                <td>{{ wish.id }}</td>
                                <td>{{ wish.message }}</td>
                                <td>
                                    <button @click="deleteWish(wish.id)" type="button" class="btn btn-danger btn-sm ms-1">ลบ</button>
                                </td>
                            </tr>
                        </tbody>
                        <tbody></tbody>
                    </table>
                    <nav>
                        <ul class="pagination">
                            <li v-for="link in wishes.links"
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
        wishes:Object
    })

    const deleteWish = (id)=> {
        if(confirm('ต้องการลบข้อความนี้หรือไม่?')){
            router.delete(`/admin/wish/${id}`)
        }
    }
</script>