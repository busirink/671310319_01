<template>
    <div class="main vh-100" :style="backgroundStyle">
        {{ krathongCounts }}
        <div class= "temple"></div>
        <div class= "river" ref="riverRef"></div>

        <!-- <div class="krathong-container"
            style="
                bottom: 54px;
                transform: scale(1.2);
                animation: 4s ease-in-out 0s infinite none running wave,19.2s linear 0s 1 normal forwards running float;
            "
        >
            <img src="/images/krathong-1.png" class="krathong">
            <div class="wish">ขอให้ได้ A ทุกวิชา</div>
        </div> -->
    </div>

</template>

<script setup>
    import { ref,h, render, onMounted, computed} from "vue"

    const props = defineProps({
        posts: {
            type: Array,
            default:()=>[]
        },
        counts:{
            type:Object
        }
    })

    const riverRef = ref(null)
    const krathongFloated = []
    // const krathongData = ref([
    //     {id:1, img:'krathong-1.png','wish':'รวยๆ'},
    //     {id:2, img:'krathong-2.png','wish':'เฮงๆ รวยๆ'},
    //     {id:3, img:'loi1.png','wish':'สาธุๆ'},
    //     {id:2, img:'loi2.png','wish':'เฮงๆ รวยๆ'},
    //     {id:2, img:'loi3.png','wish':'เฮงๆ รวยๆ'}

    // ])

    const krathongData = ref(props.posts|| [])
    const krathongCounts = ref(props.counts)
    const krathongEls = ref([])

    function loiKrathong(){
        const lanes =[
            {min: 20, max:80},
            {min: 100, max:160},
            {min: 180, max:220}
        ]
        const lane = lanes[Math.floor(Math.random()*lanes.length)]
        const scale = 0.8 + Math.random()* 0.6
        const speed = Math.random()*(26-22)+ 22
        // console.log(lane)

        const wrapper = document.createElement('dive')

        const data = krathongData.value[Math.floor (Math.random()* krathongData.value.length)]

        const krathong = h('div',{
            class:'krathong-container',
            style:{
                bottom:`${lane.min+Math.random()*(lane.max-lane.min)}px`,
                transform:`scale(${scale})`,
                animation: `4s ease-in-out 0s infinite alternate none running wave, 19.2s linear 0s 1 normal forwards running float`
            }
        },[
            h('img',{
                src:`/images/${data.img}`,
                class:'krathong'
            })
        ],[
            h('div',{
                class:'wish'
            }, data.wish)
        ])

        render(krathong, wrapper)

        riverRef.value.appendChild(wrapper)

        krathongEls.value.push(wrapper)

        setTimeout (()=> {
            if(wrapper.parentNode) {
                wrapper.parentNode.removeChild(wrapper)
            }
        }, speed*1000)
    }
    async function loopLoiKrathong(){
        while (true){
            await loiKrathong()
            const delay = 5000 + Math.random() *5000
            await new Promise(res => setTimeout(res,delay))
        }
    }
    onMounted(()=>{
        loopLoiKrathong()

        window.Echo.connector.pusher.connection.bind('connected',()=>{
            console.log('เชื่อมแย้ว')
        })
        window.Echo.connector.pusher.connection.bind('error',(err)=>{
            console.log('เชื่อมม่ายด้าย')
        })

        const channel = window.Echo.channel('new-krathong-post')

        channel.listen('.newKrathongPost',(e)=>{
            console.log('new krathong post',e)
            if(e.krathong) {
                krathongData.value.shift()
                krathongData.value.push(e.krathong)
                console.log(e.krathong.counts)
                krathongCounts.value=e.counts
            }
        })
    })
    const totalKrathong = computed()=>{
        return Object.values(krathongCounts.value).reduce((sum,count)=>sum+count,0)
    }

    const backgroundStyle = computed(()=>{
        // console.log(krathongCounts.value)
        if (krathongCounts.value[1]==6){
            return{background:'linear-gradient(to top,#283E51,#0A2342)'}
        }else{
            return{background:'linear-gradient(to top,#98E8DB,#005594)'}
        }
    })
    

</script>