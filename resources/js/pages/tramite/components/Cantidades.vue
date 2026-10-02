<template>
    <div>
        <v-chip
            class="ma-2"            
            color="entidad"
            label
            text-color="white"
            v-for="item in data" :key="item.descripcion"
            >
            <v-icon left>
                mdi-file-document-outline
            </v-icon>
            {{ item.cantidad  }} {{ item.descripcion }}
            </v-chip>    
    </div>   
</template>

<script>          
    import  { mapGetters } from 'vuex';
    export default {               
        data() {
            return {
               data: []
            }
        },
        mounted() {            
            this.getCantidades()            
        },        
        computed: {
            ...mapGetters({           
                getAreaId: "auth/getAreaId",      
            }),            
        },
        methods: {            
            getCantidades() {   
                let data = {
                dependencia_id: this.getAreaId
            }                             
                axios.post('api/tramite/remito/cantidades',data)
                    .then(response => {           
                        this.data = response.data                                 
                    })
                    .catch(e => {
                       
                    });
            },            
        }
    }
</script>

<style>
    
</style>