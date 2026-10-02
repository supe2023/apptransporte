<template>
    <div>
        <v-dialog :value="dialog" persistent width="35%">
            <v-card>                
                <v-card-text class="pb-0">
                    <v-row>
                        <v-col cols="12">
                            <table border="0" cellspacing="0" width="100%">
                                <tr>
                                    <td class="caption text-uppercase">Papeleta</td>
                                    <td style="text-align:right">{{ model.insoluto }}</td>
                                </tr>
                                <tr class="caption text-uppercase" v-for="item in model.orden_liberacion" :key="item.cod_orden">
                                    <td>{{ item.parametro.descripcion}}</td>
                                    <td style="text-align:right">{{ item.monto }}</td>
                                </tr>                                
                                <tr>
                                    <td class="font-weight-black caption text-uppercase">Total</td>
                                    <td class="font-weight-black" style="text-align:right">{{ model.total_monto }}</td>
                                </tr>
                            </table>                                                      
                        </v-col>                        
                    </v-row>                   
                </v-card-text>
                <v-card-actions>
                    <v-btn class="mt-1" @click="$emit('close_modal_montos')" color="entidad" dark>Cerrar</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>
    export default {
        props: ['id_deposito', 'dialog'],
        data() {
            return {
                model: {}
            }
        },
        mounted() {
            this.edit();
        },
        methods: {
            edit() {                
                axios.get('api/deposito/depositoPapeleta/'+this.id_deposito+'/edit')
                    .then(response => {
                        console.log(response)
                        this.model = response.data
                    })
                    .catch(error => {
                        console.log(error)
                    })
            },           
        }
    }
</script>

<style lang="scss" scoped>
    td{
        border: 1px solid black;
    }
</style>