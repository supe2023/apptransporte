<template>
    <v-row no-gutters>
        <v-col cols="12" v-if="data!=null">
            <tree :tree-data="data"></tree>
        </v-col>          
    </v-row>    
</template>

<script>    
    import Tree from "./Tree.vue";    
    export default {
        components: {
            Tree,        
        },
        props: ['numero_emision'],
        data() {
            return {
               data: null
            }
        },
        mounted() {            
            this.hojaRuta()            
        },
        computed: {
           
        },
        methods: {
            hojaRuta() {
                let data = {
                    numero_emision: this.numero_emision
                }
                
                axios.post('api/deposito/nulidad/recibidos/referenciaAll', data)
                    .then(response => {           
                        if(response.data.length>0){
                            this.data = response.data[0]       
                        }             
                                                         
                    })
                    .catch(e => {
                       
                    });
            },
            showDocumento() {                
            },
        }
    }
</script>

<style>
    
</style>