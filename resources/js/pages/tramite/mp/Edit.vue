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
                                        <v-col cols="12" md="2">
                                            <v-select v-model="model.origen_id" :items="dataOrigen"
                                                item-text="descripcion" item-value="id" label="Tipo" outlined dense
                                                :rules="rules" @change="getTipo()">
                                            </v-select>
                                        </v-col>    

                                        <v-col cols="12" md="2" v-if="model.origen_id=='02'" class="pl-1">
                                            <v-select v-model="model.periodo_expediente" :items="dataPeriodo"
                                                item-text="descripcion" item-value="id" label="Periodo" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>

                                        <v-col cols="12" md="2" v-if="model.origen_id=='02'" class="pl-1">
                                            <v-text-field v-model="model.numero_expediente" label="Expediente" outlined
                                                dense></v-text-field>
                                        </v-col>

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
                                        <v-col cols="12" md="4">
                                            <v-select v-model="model.tipo_emision_id" :items="dataTipoEmision"
                                                item-text="descripcion" item-value="id" label="Tipo solicitante" outlined dense
                                                :rules="rules" @change="getRemitente()">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="6" v-if="model.tipo_emision_id=='01'" class="pl-1">
                                            <v-autocomplete v-model="model.dependencia_id_rem" :items="dataDependencia"
                                                item-text="descripcion" item-value="id" label="MPC" outlined dense
                                                :rules="rules">
                                            </v-autocomplete>
                                        </v-col>
                                        <v-col cols="12" sm="5" v-if="model.tipo_emision_id!='01'" class="pl-1">
                                            <v-autocomplete v-model="model.remitente_id" :items="dataRemitente" item-text="descripcion" item-value="id" label="Solicitante" outlined dense 
                                            :rules="rules">
                                            </v-autocomplete>
                                        </v-col>
                                        <v-col cols="12" sm="1" class="pl-1">
                                            <v-btn outlined color="primary" @click="dialogPersona=true"
                                                >NUEVO</v-btn>
                                        </v-col>                                       
                                    </v-row>

                                    <v-row no-gutters>
                                        <v-col cols="12" md="3">
                                            <v-select v-model="model.tipo_documento_id" :items="dataTipoDocumento"
                                                item-text="descripcion" item-value="id" label="Documento" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="3" class="pl-1">
                                            <v-text-field v-model="model.numero_doc" label="N° documento" outlined
                                                dense></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="2" class="pl-1">
                                            <v-text-field v-model="model.folios" label="Folios" outlined dense>
                                            </v-text-field>
                                        </v-col>
                                        <!-- <v-col cols="12" md="2" class="pl-1">
                                            <v-select v-model="model.numero_dias_atencion" :items="plazos" label="Plazo"
                                                outlined dense clearable>
                                            </v-select>
                                        </v-col>                                         -->
                                    </v-row>

                                    <v-row no-gutters>
                                        <v-col cols="12">
                                            <v-textarea rows="2" outlined label="Asunto" auto-grow
                                                v-model="model.asunto" :rules="rules"></v-textarea>
                                        </v-col>
                                    </v-row>

                                    <v-row no-gutters>
                                        <v-col cols="12">
                                            <v-textarea rows="3" outlined label="Referencia" auto-grow
                                                v-model="model.referencia_descripcion"></v-textarea>
                                        </v-col>
                                    </v-row>

                                    <v-row no-gutters>
                                        <v-col cols="12">
                                            <v-textarea rows="3" outlined label="Observaciones" auto-grow
                                                v-model="model.observacion"></v-textarea>
                                        </v-col>
                                    </v-row>

                                    <v-row no-gutters class="pb-2 d-flex justify-space-between">
                                        <p class="title font-weight-bold mb-0">Destinatario</p>
                                        <v-btn @click="agregarDependencia()" color="entidad" outlined dark>AGREGAR
                                        </v-btn>
                                    </v-row>
                                    <v-row no-gutters v-for="(destino,key) in model.destinos" :key="key">
                                        <v-col cols="5">
                                            <v-autocomplete outlined clearable label="Dependencia"
                                                :items="dataDependencia" item-text="descripcion" item-value="id"
                                                v-model="destino.dependencia_id" dense :rules="rules"></v-autocomplete>
                                        </v-col>

                                        <v-col cols="2" class="mx-1">
                                            <v-select outlined label="Trámite" :items="dataMotivo" item-text="descripcion"
                                                item-value="id" v-model="destino.motivo_id" dense :rules="rules">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="2" class="mx-1">
                                            <v-select outlined label="Motivo" :items="dataIndicacion"
                                                item-text="descripcion" item-value="id" v-model="destino.indicacion_id"
                                                dense :rules="rules"></v-select>
                                        </v-col>
                                        <v-col cols="1" class="mx-1">
                                            <v-select outlined label="Prioridad" :items="dataPrioridad"
                                                item-text="descripcion" item-value="id" v-model="destino.prioridad_id"
                                                dense :rules="rules"></v-select>
                                        </v-col>
                                        <v-col cols="1">
                                            <v-btn fab dark small color="entidad"
                                                v-if="model.destinos.length>0 && key>0" @click="quitarDependencia(key)">
                                                <v-icon dark>
                                                    mdi-minus
                                                </v-icon>
                                            </v-btn>
                                        </v-col>
                                    </v-row>

                                    <v-row no-gutters>
                                        <v-col cols="12" md="4">
                                            <v-select disabled v-model="model.estado_id" :items="dataEstado"
                                                item-text="descripcion" item-value="id" label="Estado" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="2" class="pl-1">
                                            <v-text-field disabled v-model="model.created_at" label="Fecha registro" outlined dense
                                                ></v-text-field>
                                        </v-col>
                                    </v-row>
                                </v-col>

                                <v-col cols="12" md="4">
                                    <v-card>
                                        <v-card-title>Referencia</v-card-title>
                                        <v-card-text>
                                            <antecedente-tree :numero_emision="model.numero_emision"
                                                v-if="model.numero_emision"></antecedente-tree>
                                        </v-card-text>
                                    </v-card>

                                    <list :numero_emision="model.numero_emision" class="mt-2"
                                        v-if="model.numero_emision"></list>

                                    <archivo :numero_emision="model.numero_emision" v-if="model.numero_emision" class="mt-2"></archivo>

                                </v-col>
                            </v-row>

                            <v-row>
                                <v-col xs12 class="d-flex justify-space-between">
                                    <v-btn @click="update()" color="entidad" dark>GRABAR
                                    </v-btn>
                                    <v-btn @click="emitir()" color="entidad" dark>FINALIZAR/ENVIAR
                                    </v-btn>
                                    <v-btn outlined @click="$router.push({name:'app.tramite.mp'})" color="entidad" dark>
                                        CANCELAR
                                    </v-btn>
                                </v-col>
                            </v-row>
                        </v-form>
                    </v-card-text>
                </v-card>
            </v-col>

        </v-row>

        <!-- persona -->
        <v-dialog :value="dialogPersona" max-width="800px" persistent>
            <persona
            v-if="dialogPersona"
            @close="dialogPersona=false"
            :documento="model.documento"
            @documento="setDocumento($event)"
            >

            </persona>
        </v-dialog>

        <v-dialog :value="dialogConfirm" max-width="400px" persistent>
           <v-card>
            <v-card-title>
                <span>¿Esta seguro(a) de enviar este trámite sin referencias?</span>                        
            </v-card-title>
            <v-card-text>
                
            </v-card-text>            
            <v-card-actions>
            <v-spacer></v-spacer>          
            <v-btn color="green darken-1" text @click="emitir()">Confirmar</v-btn>
            <v-btn color="black darken-1" outlined text @click="dialogConfirm=false">Seguir modificando</v-btn>
            </v-card-actions>
            </v-card>
        </v-dialog>

    </div>
</template>

<script>
    import {
        mapGetters
    } from 'vuex';
    import AntecedenteTree from '../components/antecedente/AntecedenteTree.vue';
    import List from '../components/referencia/List.vue';
    import Persona from '../remitente/Form.vue';
    import Archivo from '../components/archivo/List.vue';

    export default {
        components: {
            AntecedenteTree,
            List,
            Persona,
            Archivo
        },
        data() {
            return {
                validForm: false,
                rules: [v => !!v || "*"],
                 model: {
                    numero_emision: null,
                },
                dataDependencia: [],
                dataDependenciaDes: [],
                dataTipoDocumento: [],
                dataEstado: [],               
                dataTipoEmision: [],
                dataOrigen: [],
                dataMotivo: [],
                dataPrioridad: [],
                dataIndicacion: [],                
                plazos: [1, 2, 3, 4, 5],
                menuFecha: false,
                menuHora: false,
                dataRemitente: [],
                dialogPersona: false,
                dialogConfirm: false,
                dataPeriodo: []
            }
        },
        computed: {
            ...mapGetters({
                getAreaId: "auth/getAreaId",
            }),
        },
        async mounted() {
            await this.getDependencias();
            await this.getEstado();
            await this.getMotivo();
            await this.getTipoEmision();
            await this.getOrigen();
            await this.getPrioridad();
            await this.getIndicacion();
            await this.getRemitente();  
            await this.getPeriodo();           
            await this.edit(this.$route.params.id); 
            this.dialogConfirm = true           
        },
        methods: {
            edit(id) {
                axios.get('api/tramite/mp/' + id + '/edit')
                    .then(response => {
                        this.model = response.data
                        if (response.data.tipo_emision_id == '01') {
                            this.model.dependencia_id_rem = response.data.dependencia_id
                        } else {
                            this.model.dependencia_id_rem = this.getAreaId
                        }
                        this.getTipoEmision();
                        this.getTipoDocumento();                        
                        this.model.fecha = moment(response.data.fecha).format("DD/MM/YYYY");                        
                        this.model.numero_expediente = (response.data.expediente)?response.data.expediente.numero_expediente:''
                        this.model.periodo_expediente = (response.data.expediente)?response.data.expediente.periodo:''
                    })
                    .catch(error => {
                        console.log(error)
                    })
            },
            update() {
                let self = this;
                if (self.$refs.form.validate()) {
                    axios
                        .put('api/tramite/mp/' + this.model.numero_emision, this.model)
                        .then(response => {
                            this.$store.commit('util/showSnackbar', {}, {
                                root: true
                            })
                        })
                        .catch(e => {
                            this.$store.commit('util/showError', e.response.data, {
                                root: true
                            })
                        });
                }
            },
            emitir() {
                let self = this;
                if (self.$refs.form.validate()) {
                    axios
                        .post('api/tramite/mp/emitir', this.model)
                        .then(response => {
                            this.$store.commit('util/showSnackbar', {}, {
                                root: true
                            })
                            this.$router.push({
                                path: "/app/tramite/mp/"
                            });
                        })
                        .catch(e => {
                            this.$store.commit('util/showError',e.response.data,{ root: true })
                            console.log(e)
                        });
                }
            },
            getDependencias() {
                axios.get('api/tramite/dependencia/byMpMpc')
                    .then(response => {
                        this.dataDependencia = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })

                axios.get('api/tramite/dependencia/byMpDes')
                    .then(response => {
                        this.dataDependenciaDes = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getTipo() {
                this.getTipoDocumento();
                this.getTipoEmision();
                this.model.tipo_emision_id = null
            },
            getTipoDocumento() {
                let params = {
                    origen_id: this.model.origen_id
                }
                axios.get('api/tramite/tipoDocumentoDependencia/byMp', {
                        params: params
                    })
                    .then(response => {
                        this.dataTipoDocumento = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getEstado() {
                let params = {
                    tabla: 'REMITO'
                }
                axios.get('api/tramite/estado', {
                        params: params
                    })
                    .then(response => {
                        this.dataEstado = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getMotivo() {
                axios.get('api/tramite/motivo')
                    .then(response => {
                        this.dataMotivo = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getTipoEmision() {
                let params = {
                    origen_id: this.model.origen_id
                }
                axios.get('api/tramite/tipo_emision', {
                        params: params
                    })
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
                        this.dataPrioridad = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getIndicacion() {
                axios.get('api/tramite/indicacion')
                    .then(response => {
                        this.dataIndicacion = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getRemitente() {

                let params = {
                   tipo_documento_id: this.model.tipo_emision_id 
                }

                axios.get('api/tramite/remitente',{params:params})
                    .then(response => {
                        this.dataRemitente = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getPeriodo() {
                axios.get('api/tramite/periodo')
                    .then(response => {
                        this.dataPeriodo = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            agregarDependencia() {
                this.model.destinos.push({
                    dependencia_id: null,
                    motivo_id: '0',
                    prioridad_id: 1,
                    indicacion: null
                })
            },
            quitarDependencia(key) {
                this.model.destinos.splice(key, 1)
            },
            setRemitente(value){
                this.model.documento=value
                this.getRemitente()
                this.dialogPersona = false
            },

        }

    }
</script>

<style lang="scss" scoped>

</style>