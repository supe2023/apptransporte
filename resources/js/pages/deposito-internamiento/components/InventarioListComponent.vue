<template>
    <div>
        <v-card v-if="inventario.length>0">
            <v-card-text>               
                <inventario-component v-for="item in inventario" v-bind:key="item.id" :iteminternado="iteminternado" :inventario="item" :inventarioregistrado="getInventarioRegistrado(item.id)"></inventario-component>
            </v-card-text>
        </v-card>       
    </div>
</template>

<script>
    import InventarioComponent from './InventarioComponent'

    export default {
        props: ['iteminternado', 'maestro_id'],
        components: {
            InventarioComponent
        },
        data() {
            return {
                inventario: [],
                inventario_registrado: [],
            }
        },
        async mounted() {
            await this.getIventarioRegistrado();                       
        },
        methods: {

            getInventario() {


                let params = {
                    maestro_id: this.maestro_id
                }

                axios
                    .get("api/deposito/inventario",{params:params} )
                    .then(response => {
                        this.inventario = response.data.data;
                    })
                    .catch(e => {
                        console.log(e);
                    });
            },
            getIventarioRegistrado() {                   

                let params = {
                    iteminternado: this.iteminternado
                }

                axios
                    .get("api/deposito/depositoInternamientoInventario",{params:params})
                    .then(response => {                         

                        this.inventario_registrado = response.data
                        
                        this.getInventario();
                    })
                    .catch(e => {
                         console.log(e)
                    });
            },
            getInventarioRegistrado(id){
                let found = this.inventario_registrado.find(element => element.inventario_id == id);
                
                if(found!=undefined){                    
                    return found;
                }                            
                return null;
            }
        }

    }
</script>

<style lang="scss" scoped>

</style>