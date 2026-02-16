<template>
    <div id ="sideBarMenu" class="col-md-3 col-lg-2 d-md-flex sidebar collapse">
        <div class="w-100 pt-3">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="/admin" class="nav-link" :class="{'active':currentPath===('/admin')}">
                        dashboard
                    </a>
                </li>
                <li class="nav-item ">
                    <a href="/admin/krathong" class="nav-link" :class="{'active':currentPath.includes('/admin/krathong')}"
                    >
                        krathong
                    </a>
                </li>
                <li class="nav-item ">
                    <a href="/admin/wish" class="nav-link":class="{'active':currentPath.includes('/admin/wish')}"
                    >
                        wish
                    </a>
                </li>
            </ul>
            <hr>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="/admin/logout" class="nav-link">
                        logout
                    </a>

                </li>
            </ul>

        </div>

    </div>
</template>
<script setup>
    import {ref} from 'vue'
    const currentPath = ref(window.location.pathname)
    console.log(currentPath.value)

</script>

<style lang="scss" scoped>
    .sidebar{
        box-shadow: inset -1px 0 0 rgba(0,0,0,.1);
        height: 100vh;
        background-color: #ccc;
        .nav-link{
            color:#333;
            &:hover,&.active{
                color:#2470dc
            }
        }
        &.show{
            position: fixed;
            top:0;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 48px 0 0;
            height: auto;
        }

    }

</style>