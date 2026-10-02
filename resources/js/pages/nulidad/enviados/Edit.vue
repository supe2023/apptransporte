<template>
    <div>
        <v-row>
            <v-col cols="12" class="pt-0">
                <v-card>
                    <v-card-text>
                        <v-form v-model="validForm" ref="form" lazy-validation>
                            <v-row no-gutters class="py-2">
                                <p class="title font-weight-bold mb-0">Editar y Enviar Nulidad</p>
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
                                        <v-col cols="12" md="3" class="pl-1" v-if="model.tipo_documento_id!='004' && dependencia != '00003' ">
                                            <v-text-field v-model="model.numero_doc" type="number" :maxlength="5" label="N° documento" outlined dense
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
                                        <v-col cols="12" md="6" v-if="model.tipo_documento_id!='003'">
                                            <v-select v-model="model.dependencia_id" :items="dataDependencia"
                                                item-text="descripcion" item-value="id" label="Destino" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="5" class="pl-1" v-if="model.tipo_documento_id!='003'">
                                            <v-select disabled v-model="model.estado_id" :items="dataEstados"
                                                item-text="descripcion" item-value="id" label="Estado" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="1" class="pl-1">
                                           <documento :item="model" v-if="model.numero_emision"></documento>
                                        </v-col>
                                    </v-row>

                                    <input type="hidden" name="numero_emision" class="form-control" v-model="model.numero_emision">
                                     <input type="hidden" name="dependencia" class="form-control" v-model="model.dependencia_id">
                                </v-col>
                                                                    
                                
                            </v-row>
                            <v-row>
                                <v-col xs12 class="d-flex justify-space-between">

                                     <v-btn @click="grabar()" color="entidad" v-if="dependencia=='00001' && model.tipo_documento_id=='003' && model.estado_id =='5' " dark>GRABAR
                                    </v-btn>

                                     <v-btn @click="update()" color="entidad" dark>{{ (model.tipo_documento_id=='003')?'FINALIZAR':'ENVIAR' }}
                                    </v-btn>

                                    <v-btn outlined @click="$router.push({name:'app.nulidad.enviados'})" color="entidad"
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
    import AntecedenteTree from '../components/antecedente/AntecedenteTree.vue';
    import Documento from './../components/Documento.vue';
    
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
                dataTipoInformeNulidad: tipo_nulidad_informe,
                dataTipoResolucionNulidad: tipo_nulidad_resolucion, 
                dependencia: null           
            }
        },
        mounted() {
            this.getDependencias();
            this.getTipoDocumento();
            this.getEstados();
            this.edit(this.$route.params.id);
            this.getDependencia();
            //this.model.dependencia_id = '00002';
        },
        methods: {
            edit(id) {
                axios.get('api/deposito/nulidad/enviados/' + id + '/edit')
                    .then(async response => {
                        this.model = response.data
                        this.model.papeleta = response.data.nulidad_proceso_papeleta.papeleta
                        this.model.tipo_documento_id = response.data.tipo_documento_id
                        this.model.tipo = response.data.tipo
                        this.model.numero_doc = response.data.numero_doc
                        this.model.fecha = response.data.fecha
                        this.model.asunto = response.data.asunto
                        this.model.observacion = response.data.observacion
                        this.model.autoridad = response.data.autoridad
                        this.model.dependencia_id = response.data.destino.dependencia_id
                        this.model.estado_id = response.data.estado_id                 
                        this.model.numero_emision = response.data.destino.numero_emision                                          
                    })
                    .catch(error => {
                        console.log(error)
                    })
            },
            update() {
                let self = this;
                if (self.$refs.form.validate()) {
                    this.model.estado_id = '1' 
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
                             this.$router.push({
                                path: "/app/nulidad/enviados/"
                            });
                        });
                }
            },
            grabar() {
                let self = this;
                if (self.$refs.form.validate()) {
                     
                    this.model.estado_id = '0' 
                    axios
                        .post('api/deposito/nulidad/enviados', this.model)
                        .then(response => {
                            this.$store.commit('util/showSnackbar', {}, { root: true }) 
                           
                        })
                        .catch(e => {
                            console.log(e)
                             this.$router.push({
                                path: "/app/nulidad/enviados/"
                            });
                        });
                }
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
                        this.dataTipoDocumento = response.data
                        //this.model.tipo_documento_id = '001';
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getEstados() {
                let params = {
                    tabla: 'DESTINO_NULIDAD'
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