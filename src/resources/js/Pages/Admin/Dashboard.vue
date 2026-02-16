<template>
    <div class="vh-100">
        <Header/>
        <div class="container-fluid">
            <div class="row">
                <SideBarMenu/>
                <div class="col-md-9 col-lg-10 p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2>Dashboard</h2>
                        
                    </div>
                    <div class="row">
                            <div class="col-md-6">
                                <ApexCharts
                                    :options="donutOptions"
                                    :series="donutSeries"
                                
                                ></ApexCharts>

                            </div>
                            <div class="col-md-6">
                                <ApexCharts
                                    :options="barOptions"
                                    :series="barSeries"
                                
                                ></ApexCharts>

                            </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

</template>

<script setup>
    import Header from '../../Components/Header.vue';
    import SideBarMenu from '../../Components/SideBarMenu.vue';

    import ApexCharts from 'vue3-apexcharts'
    import { ref,h, render, onMounted} from "vue"

    const props = defineProps({
        donutChart:Object,
        barChart:Object

    })

    const donutSeries =ref(props.donutChart.series)
    const donutOptions = ref({
        chart: {
            type:'donut',
        },
        labels:props.donutChart.labels
    })

    const barSeries = ref(props.barChart.series)
    const barOptions = ref({
        chart: {
            type:'bar',
        },
        xaxis:{
            categories:props.barChart.labels,
        }
    })

    

</script>