

<template>

 <div>
        <v-row>
            <v-col cols="12" class="pt-0">
                <v-card>
                    <v-card-text>
                        <v-form v-model="validForm" ref="form" lazy-validation>
                            <v-row no-gutters class="py-2">
                                <p class="title font-weight-bold mb-0">Registrar Nulidad</p>
                            </v-row>
                           

                             <v-row>
                                <v-col cols="12" md="8">

                                    <v-row no-gutters>
                                        <v-col cols="3">
                                            <v-text-field v-model="model.papeleta" label="Papeleta" outlined dense>
                                            </v-text-field>
                                        </v-col>
                                    </v-row>
                                    <v-row no-gutters>
                                        <v-col cols="12" md="3">
                                            <v-select v-model="model.tipo_documento_id" :items="dataTipoDocumento"
                                                item-text="descripcion" item-value="id" label="Documento" outlined dense
                                                :rules="rules" @change="changeTipoDocumento()">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="3" class="pl-1" v-if="model.tipo_documento_id=='003'">
                                            <v-select v-model="model.tipo" :items="dataTipoResolucionNulidad"
                                                item-text="descripcion" item-value="id" label="Tipo" outlined dense
                                                :rules="rules" @change="getNextNroDoc()">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="3" class="pl-1" v-if="model.tipo_documento_id=='001' || model.tipo_documento_id=='004'">
                                            <v-select v-model="model.tipo" :items="dataTipoInformeNulidad"
                                                item-text="descripcion" item-value="id" label="Tipo" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="3" class="pl-1" v-if="model.tipo_documento_id!='004'">
                                            <v-text-field v-model="model.numero_doc" label="N° documento" outlined dense
                                            ></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="1" class="pl-1" v-if="model.tipo_documento_id!='004' && model.tipo_documento_id=='003'">
                                             <v-btn                                                                                       
                                                text
                                                small
                                                color="entidad" 
                                                @click="getCorrelativo()"                                                                                                             
                                            >
                                                <v-icon>mdi-clipboard-text-search-outline</v-icon> 
                                            </v-btn>
                                        </v-col>
                                        <v-col cols="12" md="2" class="pl-1">
                                            <v-text-field v-model="model.fecha" label="Fecha" type="text" :rules="rules"
                                                required outlined dense v-mask="'##-##-####'" hint="dia-mes-año"
                                                persistent-hint>
                                            </v-text-field>
                                        </v-col>
                                    </v-row>

                                    <!-- <v-row no-gutters v-if="model.tipo_documento_id=='003'">
                                        <v-col cols="12" md="6" class="pl-1">
                                            <v-select v-model="model.inciso" :items="dataInciso"
                                                item-text="descripcion" item-value="id" label="Inciso" outlined dense clearable>
                                            </v-select>
                                        </v-col>
                                    </v-row>

                                    <v-row no-gutters v-if="model.tipo_documento_id=='002'">
                                        <v-col cols="12" md="2" class="pl-1">
                                           <v-text-field v-model="model.folios" label="Folios" outlined dense>
                                            </v-text-field>
                                        </v-col>
                                    </v-row> -->

                                    <v-row no-gutters>
                                        <v-col cols="12">
                                            <v-textarea rows="2" outlined label="Asunto" auto-grow
                                                v-model="model.asunto" :rules="rules"></v-textarea>
                                        </v-col>
                                    </v-row>
                                    <v-row no-gutters>
                                        <v-col cols="12">
                                            <v-textarea rows="3" outlined label="Observaciones" auto-grow
                                                v-model="model.observacion"></v-textarea>
                                        </v-col>
                                    </v-row>
                                    <v-row no-gutters>
                                        <v-col cols="12">
                                            <v-text-field v-model="model.autoridad" label="Autoridad" outlined dense>
                                            </v-text-field>
                                        </v-col>
                                    </v-row>
                                    <v-row no-gutters>
                                        <v-col cols="12" md="6" v-if="model.tipo_documento_id!='003'">
                                            <v-select v-model="model.dependencia_id" :items="dataDependencia"
                                                item-text="descripcion" item-value="id" label="Destino" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="4" class="pl-1" v-if="model.tipo_documento_id!='003'">
                                            <v-select disabled v-model="model.estado_id" :items="dataEstados"
                                                item-text="descripcion" item-value="id" label="Estado" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>
                                    </v-row>
                                </v-col>
                                
                            </v-row>
                            
                            <v-row>
                                <v-col xs12 class="d-flex justify-space-between">
                                    <v-btn @click="store()" color="entidad" dark>GRABAR
                                    </v-btn>
                                    <v-btn outlined @click="$router.push({name:'app.nulidad.recibidos'})" color="entidad"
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

import { tipo_nulidad_informe } from '../../../services/tipo_nulidad_informe.service';
import { tipo_nulidad_resolucion } from '../../../services/tipo_nulidad_resolucion.service';
import AntecedenteTreeAll from '../components/antecedente/AntecedenteTreeAll.vue';
import Correlativos from './../correlativo/Correlativos.vue';
import List from './../recibidos/List.vue';

export default {
        components:{
            AntecedenteTreeAll,
            Correlativos,
            List
        },
        data() {
            return {
                validForm: false,
                rules: [v => !!v || "*"],
                dataDependencia: [],
                dataTipoDocumento: [],
                dataEstados: [],
                model: {
                    papeleta: null,
                    estado_id: '5',
                    tipo_documento_id: null,
                    numero_doc: null,
                    asunto: null,
                    observacion: null,
                    numero_emision_ref: null,
                    tipo: null,
                },
                referencia: null,                
                dataTipoInformeNulidad: tipo_nulidad_informe,
                dataTipoResolucionNulidad: tipo_nulidad_resolucion,
                dialog_correlativo: false,
            }
        },
        mounted() {
            this.getDependencias();
            this.getTipoDocumento();
            this.getEstados();
            this.edit(this.$route.params.id)
            this.getNextNroDoc();
            this.model.fecha  = moment(Date.now()).format("DD-MM-YYYY")
        },
        methods: {
            edit(id) {
                axios.get('api/deposito/nulidad/recibidos/' + id + '/edit')
                    .then(async response => {     
                        this.referencia = response.data                   
                        this.model.numero_emision_ref = response.data.numero_emision
                        this.model.id_reclamo_papeleta  = response.data.id_reclamo_papeleta
                        this.model.asunto = response.data.asunto
                        this.model.observacion = response.data.observacion
                        this.model.tipo_documento_id = response.data.tipo_documento_id
                        this.model.tipo = response.data.tipo                       
                    })
                    .catch(error => {
                        console.log(error)
                    })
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
                        console.log(response);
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
            store() {
                if (this.$refs.form.validate()) {
                    axios.post('api/deposito/nulidad/recibidos/emitir', this.model)
                        .then(response => {
                            this.$store.commit('util/showSnackbar', {}, { root: true }) 
                            this.$router.push({
                                name: 'app.nulidad.recibidos.List',
                                params: {
                                    id: response.data.numero_emision
                                }
                            })
                        })
                        .catch(e => {
                            if (e.response.status == 422) {

                                let errors = Object.values(e.response.data.error);
                                let errores = errors.flat();
                                alert(errores)
                            }
                        })
                }
            },
            getNextNroDoc(){                                   

                if(this.model.tipo_documento_id=='003'){                        
                     axios.post('api/deposito/apelacion/correlativo/nextNroDoc', this.model)
                    .then(response => {                    
                        this.model.numero_doc = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
                }else{
                    this.model.numero_doc = null   
                }                                             
            },            
            getCorrelativo(){
                this.dialog_correlativo = true
            },
            seleccionar(item){
                this.model.fecha = item.fecha
                this.model.asunto = item.asunto
                this.model.numero_doc = item.numero_doc 
                this.dialog_correlativo = false               
            },
            changeTipoDocumento(){
                if(this.model.tipo_documento_id=='003'){
                    this.model.tipo = null
                }
            }
        }

    }
</script>



<style lang="scss" scoped>

</style>