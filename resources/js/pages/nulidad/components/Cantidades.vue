<template>
    <v-row no-gutters>
        <v-col cols="12" class="my-2">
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
        </v-col>
    </v-row>    
</template>

<script>          
    export default {   
        props: ['periodo'],
        data() {
            return {
               data: []
            }
        },
        mounted() {            
            this.getCantidades()            
        },        
        methods: {
            getCantidades() {
                let data = {
                    periodo: this.periodo
                }                                
                axios.post('api/deposito/nulidad/recibidos/cantidades',data)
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