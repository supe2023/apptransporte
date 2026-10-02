

<template>

 <div>
        <v-row>
            <v-col cols="12" class="pt-0">
                <v-card>
                    <v-card-text>
                        <v-form v-model="validForm" ref="form" lazy-validation>
                            <v-row no-gutters class="py-2">
                                <p class="title font-weight-bold mb-0">Elaborar Resolución</p>
                            </v-row>
                           

                             <v-row>
                                <v-col cols="12" md="8">

                                    <v-row no-gutters>
                                        <v-col cols="3">
                                            <v-text-field :maxlength="9" v-model="model.papeleta" label="Papeleta" outlined dense>
                                            </v-text-field>
                                        </v-col>
                                    </v-row>
                                    <v-row no-gutters>
                                        <v-col cols="12" md="3">
                                            <v-select  v-model="model.tipo_documento_id" :items="dataTipoDocumento"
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
                                            <v-text-field v-model="model.numero_doc" :maxlength="5"  type="number" label="N° documento" outlined dense
                                            ></v-text-field>
                                        </v-col>

                                        <v-col cols="12" md="3" class="pl-1">
                                            <v-text-field v-model="model.fecha" label="Fecha" type="text" :rules="rules"
                                                required outlined dense v-mask="'##-##-####'" hint="dia-mes-año"
                                                persistent-hint>
                                            </v-text-field>
                                        </v-col>
                                    </v-row>

                                    <v-row no-gutters>
                                        <v-col cols="12">
                                            <v-textarea rows="2" outlined label="Asunto" auto-grow
                                                v-model="model.asunto"></v-textarea>
                                        </v-col>
                                    </v-row>
                                    <v-row no-gutters>
                                        <v-col cols="12">
                                            <v-textarea rows="3" outlined label="Observaciones" auto-grow
                                                v-model="model.observacion"></v-textarea>
                                        </v-col>
                                    </v-row>
                                    <v-row no-gutters>
                                        <v-col cols="12" md="12">
                                            <v-text-field v-model="model.autoridad" label="Autoridad" outlined dense>
                                            </v-text-field>
                                        </v-col>
                                    </v-row>
                                    <v-row no-gutters>
                                        <v-col cols="12" md="6" >
                                            <v-select disabled v-model="model.dependencia_id" :items="dataDependencia"
                                                item-text="descripcion" item-value="id" label="Destino" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="6" class="pl-1" v-if="model.tipo_documento_id!='003'">
                                            <v-select disabled v-model="model.estado_id" :items="dataEstados"
                                                item-text="descripcion" item-value="id" label="Estado" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>

                                    </v-row>
                                   <!--  <v-row no-gutters>
                                        <v-col cols="12" md="1" class="pl-1">
                                           <documento :item="model" v-if="model.numero_emision"></documento>
                                        </v-col>
                                    </v-row> -->

                                        <input type="hidden" name="accion" class="form-control" v-model="model.accion">
                                        <input  type="hidden" name="numero_emision" class="form-control" v-model="model.numero_emision">
                                        <input type="hidden" name="dependencia" class="form-control" v-model="model.dependencia_id">
                                </v-col>
                                                                    
                                
                            </v-row>
                            
                            <v-row>
                                <v-col xs12 class="d-flex justify-space-between">
                                    <v-btn @click="update()"  color="entidad" dark>GRABAR</v-btn>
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
import Documento from './../components/Documento.vue';

export default {
        components:{
            AntecedenteTreeAll,
            Correlativos,
            List,
            Documento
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
                    dependencia_id: null,
                    numero_emision_ref: null,
                    numero_emision: null,
                    tipo: null,
                    accion: 'ATENDER'
                },
                referencia: null,                
                dataTipoInformeNulidad: tipo_nulidad_informe,
                dataTipoResolucionNulidad: tipo_nulidad_resolucion,
                dialog_correlativo: false,
                dependencia:null
            }
        },
        mounted() {
            this.getDependencias();
            this.getTipoDocumento();
            this.getEstados();
            this.edit(this.$route.params.id)
            //this.atender(this.$route.params.id)
            this.getNextNroDoc();
            this.model.fecha  = moment(Date.now()).format("DD-MM-YYYY");
            //this.model.dependencia_id = '00003';
            //this.model.tipo_documento_id = '001';
            this.model.accion = 'ATENDER'
            this.getDependencia();
        },
        methods: {
            edit(id) {
                axios.get('api/deposito/nulidad/recibidos/' + id + '/edit')
                    .then(async response => {     
                        this.referencia = response.data    
                        this.model.papeleta = response.data.nulidad_proceso_papeleta.papeleta
                        this.model.numero_emision_ref = response.data.numero_emision
                        this.model.numero_emision = id
                        this.model.asunto = 'DERIVADO'
                        this.model.tipo_documento_id = '003'
                        this.model.dependencia_id = '00001'
                    })
                    .catch(error => {
                        console.log(error)
                    })
            },
            getDependencias() {
                axios.get('api/deposito/nulidad/dependencia')
                    .then(response => {
                        this.dataDependencia = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getTipoDocumento() {
                axios.get('api/deposito/nulidad/tipoDocumentoDependenciaNulidad')
                    .then(response => {
                        this.dataTipoDocumento = response.data;
                        this.model.tipo_documento_id = '001';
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
                                name: 'app.nulidad.recibidos',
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
             update() {
                let self = this;
                if (self.$refs.form.validate()) {
                    axios
                        .post('api/deposito/nulidad/enviados', this.model)
                        .then(response => {
                            this.$store.commit('util/showSnackbar', {}, { root: true }) 
                            this.$router.push({
                                path: "/app/nulidad/enviados/"
                            });
                        })
                        .catch(e => {
                            console.log(e)
                        });
                }
            },
            atender() {
                if (this.$refs.form.validate()) {
                    axios.get('api/deposito/nulidad/recibidos/atender', this.model)
                        .then(response => {
                            console.log(response);
                            /* this.$store.commit('util/showSnackbar', {}, { root: true }) 
                            this.$router.push({
                                name: 'app.nulidad.recibidos',
                                params: {
                                    id: response.data.numero_emision
                                }
                            }) */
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
            },
            getDependencia() {
                let data = {
                    dependencia: '00003'
                };
                 axios.post('api/deposito/nulidad/recibidos/dependencia',data)
                    .then(response => {           
                        this.dependencia = response.data;                             
                    })
                    .catch(e => {
                       
                    });
            },
        }

    }
</script>



<style lang="scss" scoped>

</style>