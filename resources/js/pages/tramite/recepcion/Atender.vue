<template>
    <div>
        <v-row>
            <v-col cols="12" class="pt-0">
                <v-card>
                    <v-card-text>
                        <v-form v-model="validForm" ref="form" lazy-validation>
                            <v-row no-gutters class="py-2">
                                <p class="title font-weight-bold mb-0">Elaborar</p>
                            </v-row>

                            <v-row>
                                <v-col cols="12" md="8">
                                    <v-row no-gutters>
                                        <v-col cols="12" md="3">
                                            <v-select v-model="model.tipo_documento_id" :items="dataTipoDocumento"
                                                item-text="descripcion" item-value="id" label="Documento" outlined dense
                                                :rules="rules" @change="getNextNroDoc()">
                                            </v-select>
                                        </v-col>                                        
                                        <v-col cols="12" md="3" class="pl-1">
                                            <v-text-field v-model="model.numero_doc" label="N° documento" outlined dense
                                            ></v-text-field>
                                        </v-col>                                                                            
                                        <v-col cols="12" md="2" class="pl-1">
                                           <v-text-field v-model="model.folios" label="Folios" outlined dense>
                                            </v-text-field>
                                        </v-col>
                                        <!-- <v-col cols="12" md="2" class="pl-1">
                                            <v-select v-model="model.numero_dias_atencion" :items="plazos"
                                            label="Plazo" outlined dense clearable>
                                            </v-select>
                                        </v-col> -->
                                        <v-col cols="12" md="2" class="pl-1"> 
                                             <v-text-field
                                                v-model="model.fecha"
                                                append-icon="mdi-calendar"
                                                :rules="rules"                                                                              
                                                label="Fecha"
                                                hint="dd/mm/yyyy" 
                                                outlined           
                                                dense                    
                                                v-mask="'##/##/####'"                                  
                                            ></v-text-field>                                  
                                            <!-- <v-menu v-model="menuFecha" :close-on-content-click="false" :nudge-right="40"
                                                transition="scale-transition" offset-y min-width="290px">
                                                <template v-slot:activator="{ on }">
                                                <v-text-field v-model="model.fecha" label="Fecha"
                                                    readonly v-on="on" :rules="rules" outlined dense></v-text-field>
                                                </template>
                                                <v-date-picker v-model="model.fecha" no-title scrollable
                                                @input="menuFecha = false"></v-date-picker>
                                            </v-menu> -->
                                        </v-col> 
                                        <v-col cols="12" md="1" class="pl-1">
                                            <v-menu
                                                ref="menu"
                                                v-model="menuHora"
                                                :close-on-content-click="false"
                                                :nudge-right="40"
                                                :return-value.sync="model.hora"
                                                transition="scale-transition"
                                                offset-y
                                                max-width="290px"
                                                min-width="290px"
                                            >
                                                <template v-slot:activator="{ on, attrs }">
                                                <v-text-field
                                                    v-model="model.hora"
                                                    label="Hora"                                           
                                                    readonly
                                                    v-bind="attrs"
                                                    v-on="on"
                                                    outlined dense
                                                    :rules="rules"
                                                ></v-text-field>
                                                </template>
                                                <v-time-picker
                                                v-if="menuHora"
                                                v-model="model.hora"
                                                @click:minute="$refs.menu.save(model.hora)"
                                                ></v-time-picker>
                                            </v-menu>
                                        </v-col>
                                    </v-row>                                                           
                                    <v-row no-gutters>
                                        <v-col cols="12">
                                            <v-textarea rows="2" outlined label="Asunto" auto-grow
                                                v-model="model.asunto" :rules="rules" :disabled="model.tipo_documento_id=='003'"></v-textarea>
                                        </v-col>
                                    </v-row>

                                    <v-row no-gutters>
                                        <v-col cols="12">
                                            <v-textarea rows="3" outlined label="Referencia" auto-grow
                                                v-model="model.referencia_descripcion" :disabled="model.tipo_documento_id=='003'"></v-textarea>
                                        </v-col>
                                    </v-row>
                                    
                                    <v-row no-gutters>
                                        <v-col cols="12">
                                            <v-textarea rows="3" outlined label="Observación" auto-grow
                                                v-model="model.observacion" :disabled="model.tipo_documento_id=='003'"></v-textarea>
                                        </v-col>
                                    </v-row>                                

                                    <v-row no-gutters class="pb-2 d-flex justify-space-between">
                                        <p class="title font-weight-bold mb-0">Destinatario</p>
                                        <v-btn @click="agregarDependencia()" color="entidad" outlined dark>AGREGAR</v-btn>
                                    </v-row>
                                    <v-row no-gutters v-for="(destino,key) in model.destinos" :key="key">
                                        <v-col cols="5">
                                            <v-autocomplete outlined clearable label="Dependencia" :items="dataDependencia"
                                                item-text="descripcion" item-value="id"
                                                v-model="destino.dependencia_id" dense :rules="rules"></v-autocomplete>
                                        </v-col>
                                       <v-col cols="2" class="mx-1">
                                            <v-select outlined label="Trámite" :items="motivos" item-text="descripcion"
                                                item-value="id" v-model="destino.motivo_id" dense :rules="rules"></v-select>
                                        </v-col>
                                        <v-col cols="2" class="mx-1">                                    
                                            <v-select outlined label="Motivo" :items="indicaciones" item-text="descripcion"
                                                item-value="id" v-model="destino.indicacion_id" dense :rules="rules"></v-select>
                                        </v-col>
                                        <v-col cols="1" class="mx-1">
                                            <v-select outlined label="Prioridad" :items="prioridades" item-text="descripcion"
                                                item-value="id" v-model="destino.prioridad_id" dense :rules="rules"></v-select>
                                        </v-col>                                 
                                        <v-col cols="1">
                                            <v-btn fab dark small color="entidad"
                                                v-if="model.destinos.length>0 && key>0"
                                                @click="quitarDependencia(key)">
                                                <v-icon dark>
                                                    mdi-minus
                                                </v-icon>
                                            </v-btn>
                                        </v-col>
                                    </v-row>

                                    <v-row no-gutters>                                        
                                        <v-col cols="12" md="4">
                                            <v-select disabled v-model="model.estado_id" :items="dataEstados"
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
                                           <antecedente-tree-all :numero_emision="model.numero_emision_ref" v-if="model.numero_emision_ref"></antecedente-tree-all>   
                                        </v-card-text>
                                    </v-card>
                                </v-col>
                            </v-row>
                            <v-row>
                                <v-col xs12 class="d-flex justify-space-between">
                                    <v-btn @click="store()" color="entidad" dark>GRABAR
                                    </v-btn>
                                    <v-btn outlined @click="$router.push({name:'app.tramite.recepcion'})" color="entidad"
                                        dark>CANCELAR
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
    import  { mapGetters } from 'vuex';    
    import AntecedenteTreeAll from '../components/antecedente/AntecedenteTreeAll.vue';    

    export default {
        components:{
            AntecedenteTreeAll            
        },
        data() {
            return {
                validForm: false,
                rules: [v => !!v || "*"],
                dataDependencia: [],
                dataTipoDocumento: [],
                dataEstados: [],
                model: {
                    estado_id: '5',
                    tipo_documento_id: null,
                    numero_doc: null,
                    asunto: null,
                    observacion: null,
                    numero_emision_ref: null,
                    id_reclamo_papeleta: null,
                    tipo: null,
                    inciso: null,
                    destinos: []
                },
                referencia: null,  
                motivos: [],                                                           
                prioridades: [],
                indicaciones: [],
                plazos: [1,2,3,4,5], 
                menuFecha: false,
                menuHora: false,
            }
        },
        computed: {
            ...mapGetters({           
                getAreaId: "auth/getAreaId",      
            }),            
        },
        mounted() {
            this.getDependencias();
            this.getTipoDocumento();
            this.getEstados();
            this.getMotivos();                               
            this.getTipoEmision();
            this.getOrigen();
            this.getPrioridad();
            this.agregarDependencia();
            this.getIndicacion();
            this.edit(this.$route.params.id); 
            this.model.fecha  = moment(Date.now()).format("DD/MM/YYYY");
            this.model.hora = moment(Date.now()).format("HH:mm");
        },
        methods: {            
            edit(id) {
                axios.get('api/tramite/remito/' + id + '/edit')
                    .then(async response => {     
                        this.referencia = response.data                   
                        this.model.numero_emision_ref = response.data.numero_emision   
                        this.model.asunto = response.data.asunto                     
                        this.model.observacion = response.data.observacion 
                        this.model.referencia_descripcion = response.data.referencia_descripcion 
                        this.model.dependencia_id_rem = this.getAreaId                       
                    })
                    .catch(error => {
                        console.log(error)
                    })
            },
            store() {
                if (this.$refs.form.validate()) {
                    axios.post('api/tramite/remito', this.model)
                        .then(response => {
                            this.$store.commit('util/showSnackbar', {}, { root: true }) 
                            this.$router.push({
                                name: 'app.tramite.remito.edit',
                                params: {
                                    id: response.data.numero_emision
                                }
                            })
                        })
                        .catch(e => {
                            this.$store.commit('util/showError',e.response.data,{ root: true })
                        })
                }
            },
            getDependencias() {

                let params = {
                    dependencia_id : this.getAreaId
                }

                axios.get('api/tramite/dependencia',{params:params})
                    .then(response => {
                        this.dataDependencia = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getTipoDocumento() {
                let params = {
                    dependencia_id : this.getAreaId
                }
                axios.get('api/tramite/tipoDocumentoDependencia',{params:params})
                    .then(response => {
                        this.dataTipoDocumento = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getEstados() {
                let params = {
                    tabla: 'REMITO'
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
            getNextNroDoc(){                                 

                axios.post('api/tramite/remito/nextNroDoc', this.model)
                    .then(response => {                    
                        this.model.numero_doc = response.data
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
            getTipoEmision() {

                let params = {
                    origen_id: this.model.origen_id
                } 

                axios.get('api/tramite/tipo_emision',{params:params})
                    .then(response => {
                        this.dataTipoEmision = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getOrigen() {
                axios.get('api/tramite/origen')
                    .then(response => {
                        this.dataOrigen = response.data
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
            agregarDependencia() {
                this.model.destinos.push({
                    dependencia_id: null,
                    motivo_id: '0',                    
                    prioridad_id: null,    
                    indicacion: null
                })
            },
            quitarDependencia(key) {
                this.model.destinos.splice(key, 1)
            },
        }

    }
</script>

<style lang="scss" scoped>

</style>