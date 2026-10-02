<template>
    <div>
        <v-row>
            <v-col cols="12" class="pt-0">
                <v-card>
                    <v-card-text>
                        <v-form v-model="validForm" ref="form" lazy-validation>
                            <v-row no-gutters class="py-2">
                                <p class="title font-weight-bold mb-0">Recepción</p>
                            </v-row>

                            <v-row>
                                <v-col cols="12" md="8">
                                    <v-row no-gutters>
                                        <v-col cols="12" md="4">
                                            <v-select disabled v-model="model.tipo_documento_id"
                                                :items="dataTipoDocumento" item-text="descripcion" item-value="id"
                                                label="Documento" outlined dense :rules="rules">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="4" class="pl-1" v-if="model.tipo_documento_id!='004'">
                                            <v-text-field disabled v-model="model.numero_doc" label="N° documento"
                                                outlined dense :rules="rules"></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="4" class="pl-1">
                                            <v-text-field disabled v-model="model.fecha" label="Fecha" type="text"
                                                :rules="rules" required outlined dense v-mask="'##-##-####'"
                                                hint="dia-mes-año" persistent-hint>
                                            </v-text-field>
                                        </v-col>
                                    </v-row>
                                    <v-row no-gutters>
                                        <v-col cols="12">
                                            <v-textarea disabled rows="2" outlined label="Asunto" auto-grow
                                                v-model="model.asunto" :rules="rules"></v-textarea>
                                        </v-col>
                                    </v-row>
                                    <v-row no-gutters>
                                        <v-col cols="12">
                                            <v-textarea disabled rows="3" outlined label="Observaciones" auto-grow
                                                v-model="model.observacion"></v-textarea>
                                        </v-col>
                                    </v-row>
                                    
                                    <v-row no-gutters>
                                        <v-col cols="12" md="6">
                                            <v-select disabled v-model="model.dependencia_id" :items="dataDependencia"
                                                item-text="descripcion" item-value="id" label="Destino" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="4" class="pl-1">
                                            <v-select disabled v-model="model.estado_id" :items="dataEstados"
                                                item-text="descripcion" item-value="id" label="Estado" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="1" class="pl-1">
                                           <documento :item="model" v-if="model.numero_emision"></documento>
                                         </v-col>                                    
                                    </v-row>
                                </v-col>
                                <v-col cols="12" md="4">
                                    <v-card>
                                        <v-card-title>Referencia</v-card-title>
                                        <v-card-text>
                                            <div>
                                                <antecedente-tree :numero_emision="model.numero_emision" v-if="model.numero_emision"></antecedente-tree>                                              
                                            </div>                                            
                                        </v-card-text>
                                    </v-card>
                                </v-col>
                            </v-row>
                            <v-row>
                                <v-col xs12 class="d-flex justify-space-between">
                                    <v-btn @click="update()" color="entidad" dark>RECEPCIONAR
                                    </v-btn>
                                    <v-btn outlined @click="$router.push({name:'app.apelacion.recepcion'})"
                                        color="entidad" dark>CANCELAR
                                    </v-btn>
                                </v-col>
                            </v-row>
                        </v-form>
                    </v-card-text>
                </v-card>
            </v-col>

        </v-row>
    </div>
</template>

<script>
    import AntecedenteTree from '../components/antecedente/AntecedenteTree.vue'
    import Documento from './../components/Documento.vue'
    export default {
        components:{
            AntecedenteTree,
            Documento
        },
        data() {
            return {
                validForm: false,
                rules: [v => !!v || "*"],
                dataDependencia: [],
                dataTipoDocumento: [],
                dataEstados: [],
                model: {},                
            }
        },
        mounted() {
            this.getDependencias();
            this.getTipoDocumento();
            this.getEstados();
            this.edit(this.$route.params.id)
        },
        methods: {
            edit(id) {
                axios.get('api/deposito/apelacion/remito/' + id + '/edit')
                    .then(async response => {
                        this.model = response.data
                        this.model.dependencia_id = response.data.destino.dependencia_id
                        this.model.estado_id = response.data.destino.estado_id                                               
                    })
                    .catch(error => {
                        console.log(error)
                    })
            },
            update() {
                let self = this;
                if (self.$refs.form.validate()) {
                    axios
                        .post('api/deposito/apelacion/destino/recepcionar', this.model)
                        .then(response => {
                            this.$store.commit('util/showSnackbar', {}, { root: true }) 
                            this.$router.push({
                                path: "/app/apelacion/recepcion/"
                            });
                        })
                        .catch(e => {
                            console.log(e)
                        });
                }
            },
            getDependencias() {
                axios.get('api/deposito/apelacion/dependencia')
                    .then(response => {
                        this.dataDependencia = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getTipoDocumento() {
                axios.get('api/deposito/apelacion/tipoDocumentoDependencia')
                    .then(response => {
                        this.dataTipoDocumento = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getEstados() {
                let params = {
                    tabla: 'DESTINO'
                }
                axios.get('api/deposito/apelacion/estado', {
                        params: params
                    })
                    .then(response => {
                        this.dataEstados = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },            
        }

    }
</script>

<style lang="scss" scoped>

</style>