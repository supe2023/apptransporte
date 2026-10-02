<template>
    <div>
        <v-card>
            <v-card-title>
                <v-row no-gutters>
                    <v-col cols="12" md="6"><span>Expedientes</span></v-col>
                    <v-col cols="12" md="6" class="d-flex justify-end">
                        <v-btn @click="dialog_registrar=true" class="entidad" dark v-show="numero_emision">
                            Añadir
                            <v-icon right dark>mdi-file-plus-outline</v-icon>
                        </v-btn>
                    </v-col>
                </v-row>
            </v-card-title>
            <v-card-text>
                <v-simple-table v-if="data.length>0">
                    <template v-slot:default>
                        <thead>
                            <tr>                                
                                <th>Exp. adm</th>
                                <th v-show="numero_emision">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item ) in data" :key="item.id">
                               
                                <td>{{ item.expediente.sistema_reclamo.NRO_DOC_RECLAMO }}</td>
                                 <td v-show="numero_emision">
                                    <v-btn icon small color="error" @click="eliminar(item)">
                                        <v-icon>mdi-delete</v-icon>
                                    </v-btn>
                                </td>
                            </tr>
                        </tbody>

                    </template>
                </v-simple-table>

                <v-alert class="mt-2" dense type="info" v-else>
                    No hay expedientes adicionales.
                </v-alert>
            </v-card-text>
        </v-card>

        <v-dialog v-model="dialog_registrar" max-width="98%">
            <v-card>
                <!-- <v-card-title>
                    <span>Añadir exp.</span>
                </v-card-title> -->
                <v-card-text>
                    <expediente :numero_emi="numero_emision" @store="index"></expediente>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="black darken-1" outlined text @click="dialog_registrar=false">Cancelar</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>
    import Expediente from './Expediente.vue'
    export default {
        props: ['numero_emision','id_reclamo_papeleta'],
        components: {
            Expediente,
        },
        data() {
            return {
                dialog_registrar: false,
                data: [],
            }
        },
        computed: {},
        mounted() {
            this.index();
        },
        methods: {
            index() {
                let params = {
                    id_reclamo_papeleta: this.id_reclamo_papeleta
                }
                axios.get('api/deposito/apelacion/remito-expediente', {
                        params: params
                    })
                    .then(response => {
                        this.data = response.data
                    })
                    .catch(error => {})
            },
            eliminar(item){
                axios.delete('api/deposito/apelacion/remito-expediente/'+item.id)
                .then(response => {                    
                    this.$store.commit('util/showSnackbar', {}, { root: true }) 
                    this.index();
                })
                .catch(e => {
                    console.log(e)
                })
            }
        }
    };
</script>

<style scoped>
</style>