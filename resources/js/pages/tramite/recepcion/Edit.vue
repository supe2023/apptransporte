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
                                        <v-col cols="12" md="8" v-if="model.tipo_emision=='01'">
                                            <v-autocomplete disabled v-model="model.dependencia_id" :items="dataDependencia"
                                                item-text="descripcion" item-value="id" label="MPC" outlined dense
                                                :rules="rules">
                                            </v-autocomplete>
                                        </v-col>

                                        <v-col cols="12" md="2" v-if="model.tipo_emision=='02'">
                                            <v-text-field disabled v-model="model.ruc" label="RUC" outlined dense></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="6" class="pl-1" v-if="model.tipo_emision=='02'">
                                            <v-text-field disabled v-model="model.empleado_emi_descripcion" label="Razón social" outlined dense
                                                :rules="rules"></v-text-field>
                                        </v-col>
                                        
                                        <v-col cols="12" md="2" v-if="model.tipo_emision=='03'">
                                            <v-text-field disabled v-model="model.dni" label="DNI" outlined dense></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="6" class="pl-1" v-if="model.tipo_emision=='03'">
                                            <v-text-field disabled v-model="model.empleado_emi_descripcion" label="Nombres completos" outlined dense
                                                :rules="rules"></v-text-field>
                                        </v-col>

                                        <v-col cols="12" md="6" v-if="model.tipo_emision=='04'">
                                            <v-text-field disabled v-model="model.empleado_emi_descripcion" label="Nombres" outlined dense
                                                :rules="rules"></v-text-field>
                                        </v-col>
                                    </v-row>

                                    <v-row no-gutters>
                                        <v-col cols="12" md="3">
                                            <v-select disabled v-model="model.tipo_documento_id"
                                                :items="dataTipoDocumento" item-text="descripcion" item-value="id"
                                                label="Documento" outlined dense :rules="rules">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="2" class="pl-1">
                                            <v-text-field disabled v-model="model.numero_doc" label="N° documento"
                                                outlined dense :rules="rules"></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="2" class="pl-1">
                                            <v-text-field disabled v-model="model.folios" label="Folios" outlined dense>
                                            </v-text-field>
                                        </v-col>                                        
                                        <v-col cols="12" md="3" class="pl-1">
                                            <v-text-field disabled v-model="model.fecha" label="Fecha" type="text"
                                                :rules="rules" required outlined dense v-mask="'##-##-####'">
                                            </v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="1" class="pl-1">
                                            <v-text-field disabled v-model="model.hora" label="Hora" type="text"
                                                :rules="rules" required outlined dense>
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
                                            <v-textarea disabled rows="3" outlined label="Referencia" auto-grow
                                                v-model="model.referencia_descripcion"></v-textarea>
                                        </v-col>
                                    </v-row>
                                    
                                    <v-row no-gutters>
                                        <v-col cols="12">
                                            <v-textarea disabled rows="3" outlined label="Observación" auto-grow
                                                v-model="model.observacion"></v-textarea>
                                        </v-col>
                                    </v-row>
                                    
                                    <v-row no-gutters>  
                                        <v-col ols="12" md="2" class="mx-1">
                                            <v-select disabled outlined label="Trámite" :items="motivos" item-text="descripcion"
                                                item-value="id" v-model="model.destino.motivo_id" dense :rules="rules"></v-select>
                                        </v-col>
                                        <v-col ols="12" md="4" class="mx-1">                                            
                                            <v-select disabled outlined label="Motivo" :items="indicaciones" item-text="descripcion"
                                                item-value="id" v-model="model.destino.indicacion_id" dense :rules="rules"></v-select>
                                        </v-col>
                                        <v-col ols="12" md="2" class="mx-1">
                                            <v-select disabled outlined label="Prioridad" :items="prioridades" item-text="descripcion"
                                                item-value="id" v-model="model.destino.prioridad_id" dense :rules="rules"></v-select>
                                        </v-col>                                       
                                        <v-col cols="12" md="3" class="pl-1">
                                            <v-select disabled v-model="model.destino.estado_id" :items="dataEstados"
                                                item-text="descripcion" item-value="id" label="Estado" outlined dense
                                                :rules="rules">
                                            </v-select>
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

                                    <archivo :numero_emision="model.numero_emision" v-if="model.numero_emision" class="mt-2"></archivo>

                                </v-col>                               
                            </v-row>
                            <v-row>
                                <v-col xs12 class="d-flex justify-space-between">
                                    <v-btn @click="recepcionar()" color="entidad" dark>RECEPCIONAR
                                    </v-btn>
                                    <v-btn @click="quitarRecepcion()" color="entidad" dark> QUITAR RECEPCIÓN/DESARCHIVAR
                                    </v-btn>
                                     <v-btn @click="archivar()" color="entidad" dark>ARCHIVAR
                                    </v-btn>
                                    <v-btn outlined @click="$router.push({name:'app.tramite.recepcion'})"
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
    import AntecedenteTree from '../components/antecedente/AntecedenteTree.vue';
    import Archivo from '../components/archivo/List.vue';

    export default {
        components:{
            AntecedenteTree,
            Archivo         
        },
        data() {
            return {
                validForm: false,
                rules: [v => !!v || "*"],
                dataDependencia: [],
                dataTipoDocumento: [],
                dataEstados: [],
                model: {
                    destino: {}
                },     
                motivos: [],
                prioridades: [],
                indicaciones: [],           
            }
        },
        mounted() {
            this.getDependencias();
            this.getTipoDocumento();
            this.getEstados();
            this.getMotivos();
            this.getPrioridad();
            this.getIndicacion();
            this.edit(this.$route.params.id)
        },
        methods: {
            edit(id) {
                axios.get('api/tramite/remito/' + id + '/edit')
                    .then(async response => {
                        this.model = response.data
                        this.model.dependencia_id = response.data.destino.dependencia_id
                        this.model.estado_id = response.data.destino.estado_id                                               
                    })
                    .catch(error => {
                        console.log(error)
                    })
            },
            recepcionar() {                               
                axios
                    .post('api/tramite/destino/recepcionar', this.model)
                    .then(response => {
                        this.$router.push({
                            path: "/app/tramite/recepcion/"
                        });
                    })
                    .catch(e => {
                        console.log(e)
                    });                
            },
            archivar() {                               
                axios
                    .post('api/tramite/destino/archivar', this.model)
                    .then(response => {
                        this.$router.push({
                            path: "/app/tramite/recepcion/"
                        });
                    })
                    .catch(e => {
                        console.log(e)
                    });                
            },
            quitarRecepcion(){
                axios
                    .post('api/tramite/destino/anular', this.model)
                    .then(response => {
                        this.$router.push({
                            path: "/app/tramite/recepcion/"
                        });
                    })
                    .catch(e => {
                        console.log(e)
                    });
            },
            getDependencias() {                
                axios.get('api/tramite/dependencia')
                    .then(response => {
                        this.dataDependencia = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getTipoDocumento() {
                axios.get('api/tramite/tipoDocumento')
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
                axios.get('api/tramite/estado', {
                        params: params
                    })
                    .then(response => {
                        this.dataEstados = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getPrioridad() {
                axios.get('api/tramite/prioridad')
                    .then(response => {
                        this.prioridades = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getIndicacion() {
                axios.get('api/tramite/indicacion')
                    .then(response => {
                        this.indicaciones = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getMotivos() {
                axios.get('api/tramite/motivo')
                    .then(response => {
                        this.motivos = response.data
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