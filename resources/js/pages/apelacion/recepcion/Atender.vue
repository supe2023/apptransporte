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
                                                :rules="rules" @change="changeTipoDocumento()">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="3" class="pl-1" v-if="model.tipo_documento_id=='003'">
                                            <v-select v-model="model.tipo" :items="dataTipoResolucion"
                                                item-text="descripcion" item-value="id" label="Tipo" outlined dense
                                                :rules="rules" @change="getNextNroDoc()">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="3" class="pl-1" v-if="model.tipo_documento_id=='001' || model.tipo_documento_id=='004'">
                                            <v-select v-model="model.tipo" :items="dataTipoInforme"
                                                item-text="descripcion" item-value="id" label="Tipo" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>

                                        <v-col cols="12" md="3" class="pl-1" v-if="model.tipo_documento_id=='002'">
                                            <v-select v-model="model.tipo" :items="dataTipoMemorando"
                                                item-text="descripcion" item-value="id" label="Tipo" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>

                                        <v-col cols="12" md="3" class="pl-1" v-if="model.tipo_documento_id=='006'">
                                            <v-select v-model="model.tipo" :items="dataTipoCarta"
                                                item-text="descripcion" item-value="id" label="Tipo" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>

                                        <v-col cols="12" md="3" class="pl-1" v-if="model.tipo_documento_id!='004' && model.tipo_documento_id!='001'">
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

                                    <v-row no-gutters v-if="model.tipo_documento_id=='003'">
                                        <v-col cols="12">
                                            <v-textarea rows="4" outlined label="Argumentos del administrado" auto-grow
                                                v-model="model.argumento"></v-textarea>
                                        </v-col>
                                    </v-row>

                                    <v-row no-gutters v-if="model.tipo_documento_id=='003'">
                                        <v-col cols="12">
                                            <v-textarea rows="4" outlined label="Argumentos de la gerencia" auto-grow
                                                v-model="model.argumento_gerencia"></v-textarea>
                                        </v-col>
                                    </v-row>

                                    <v-row no-gutters v-if="model.tipo_documento_id=='003' || model.tipo_documento_id=='005' || model.tipo_documento_id=='007' || model.tipo_documento_id=='008'">
                                        <v-col cols="12" md="6" class="pl-1">
                                            <v-text-field v-model="model.informe_abg" label="N° Informe Abogado" maxlength="6" outlined dense
                                            ></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="6" class="pl-1" v-if="model.tipo_documento_id=='003' || model.tipo_documento_id=='005' || model.tipo_documento_id=='007' || model.tipo_documento_id=='008'">
                                            <v-select
                                                v-if="!resultadoOtros"
                                                v-model="model.resultado"
                                                :items="dataResultado"
                                                item-text="descripcion"
                                                item-value="descripcion"
                                                label="Resultado"
                                                outlined dense
                                                :rules="rules"
                                                @change="onResultadoChange"
                                            ></v-select>
                                            <v-text-field
                                                v-else
                                                v-model="model.resultado"
                                                label="Resultado (Otros)"
                                                outlined dense
                                                :rules="rules"
                                                append-icon="mdi-close"
                                                @click:append="resultadoOtros = false; model.resultado = ''"
                                            ></v-text-field>
                                        </v-col>
                                    </v-row>


                                    <v-row no-gutters v-if="model.tipo_documento_id=='006'">
                                        <v-col cols="12" md="12" class="pl-1" v-if="model.tipo_documento_id=='006'">
                                            <v-text-field v-model="model.informe_abg" label="N° Informe Abogado" maxlength="6" outlined dense
                                            ></v-text-field>
                                        </v-col>
                                    </v-row>


                                    <v-row no-gutters v-if="model.tipo_documento_id=='002'">
                                        <v-col cols="12" md="2" class="pl-1">
                                            <v-text-field v-model="model.folios" label="Folios" outlined dense>
                                            </v-text-field>
                                        </v-col>
                                    </v-row>

                                    <v-row no-gutters v-if="model.tipo_documento_id=='001' || model.tipo_documento_id=='004' || model.tipo_documento_id=='002' || model.tipo_documento_id=='006'">
                                        <v-col cols="12">
                                            <v-textarea rows="2" outlined label="Asunto" auto-grow
                                                v-model="model.asunto" :rules="rules"></v-textarea>
                                        </v-col>
                                    </v-row>
                                    <v-row no-gutters v-if="model.tipo_documento_id=='001' || model.tipo_documento_id=='004'">
                                        <v-col cols="12">
                                            <v-textarea rows="3" outlined label="Observaciones" auto-grow
                                                v-model="model.observacion"></v-textarea>
                                        </v-col>
                                    </v-row>

                                    <v-row no-gutters v-if="model.tipo_documento_id=='001'">
                                        <v-col cols="12" md="6">
                                            <v-text-field v-model="model.autoridad" label="Autoridad" outlined dense>
                                            </v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="6" v-if="model.tipo_documento_id=='001'">
                                            <v-select v-model="model.exp_copia" :items="dataExpediente"
                                                item-text="descripcion" item-value="id" label="Expediente" outlined dense>
                                            </v-select>
                                        </v-col>
                                    </v-row>

                                    <v-row no-gutters v-if="model.tipo_documento_id=='003' || model.tipo_documento_id=='004'">
                                        <v-col cols="12" md="6">
                                            <v-text-field v-model="model.autoridad" label="Expediente Descargo Nulidad" outlined dense>
                                            </v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="6">
                                            <v-text-field v-model="model.fechadescargo" label="Fecha Descargo Nulidad" type="text" 
                                                outlined dense v-mask="'##-##-####'" hint="dia-mes-año" >
                                            </v-text-field>
                                        </v-col>
                                    </v-row>

                                    <v-row no-gutters v-if="model.tipo_documento_id=='005' || model.tipo_documento_id=='007' || model.tipo_documento_id=='008'" align="center">
                                        <v-col cols="12" md="12" class="d-flex align-center mb-6">
                                            <v-file-input
                                            v-model="fileUpload"
                                            label="Subir Archivo PDF"
                                            accept=".pdf"
                                            dense
                                            outlined
                                            :rules="[
                                                v => !!v || 'Debe seleccionar un archivo',
                                                v => !v || v.size <= 5 * 1024 * 1024 || 'El archivo debe ser menor a 5MB'
                                            ]"
                                            class="flex-grow-1"
                                            ></v-file-input>


                                        </v-col>
                                    </v-row>

                                    <v-row no-gutters>
                                        <v-col cols="12" md="6" v-if="model.tipo_documento_id=='001' || model.tipo_documento_id=='002' || model.tipo_documento_id=='004'">
                                            <v-select v-model="model.dependencia_id" :items="dataDependencia"
                                                item-text="descripcion" item-value="id" label="Destino" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="4" class="pl-1" v-if="model.tipo_documento_id=='001' || model.tipo_documento_id=='002' || model.tipo_documento_id=='004'">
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

                                    <list :numero_emision="null" :id_reclamo_papeleta="model.id_reclamo_papeleta" class="mt-2" v-if="model.id_reclamo_papeleta"></list>

                                </v-col>
                            </v-row>
                            <v-row>
                                <v-col xs12 class="d-flex justify-space-between">
                                    <v-btn @click="store()" color="entidad" dark>GRABAR
                                    </v-btn>
                                    <v-btn outlined @click="$router.push({name:'app.apelacion.recepcion'})" color="entidad"
                                        dark>CANCELAR
                                    </v-btn>
                                </v-col>
                            </v-row>
                        </v-form>
                    </v-card-text>
                </v-card>
            </v-col>

        </v-row>


        <v-dialog
            v-model="dialog_correlativo"
            max-width="90%"
        >
            <v-card>
            <v-card-title>
                <span>Correlativos</span>
            </v-card-title>
            <v-card-text>
                <correlativos @seleccionar="seleccionar($event)"></correlativos>
            </v-card-text>
            <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn color="black darken-1" outlined text @click="dialog_correlativo=false">Cancelar</v-btn>
            </v-card-actions>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>
    import { tipo_resolucion } from './../../../services/tipo_resolucion.service';
    import { tipo_informe } from './../../../services/tipo_informe.service';
    import { tipo_memorando } from './../../../services/tipo_memorando.service';
    import { tipo_carta } from './../../../services/tipo_carta.service';
    import { incisos } from './../../../services/incisos.service';
    import AntecedenteTreeAll from '../components/antecedente/AntecedenteTreeAll.vue';
    import Correlativos from './../correlativo/Correlativos.vue';
    import List from './../remito/expediente/List.vue';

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
                dataEncauzamiento:[],
                dataAcumulacion:[],
                dataResultado:[],
                dataTipoDocumento: [],
                dataEstados: [],
                dataExpediente:[],
                model: {
                    estado_id: '5',
                    tipo_documento_id: '',
                    numero_doc: '',
                    asunto: '',
                    observacion: '',
                    argumento: '',
                    informe_abg: '',
                    exp_copia: '',
                    numero_emision_ref: '',
                    id_reclamo_papeleta: '',
                    tipo: '',
                    inciso: '',
                    argumento_gerencia: '',
                },
                fileUpload: null,
                referencia: null,
                resultadoOtros: false,
                dataTipoResolucion: tipo_resolucion,
                dataTipoInforme: tipo_informe,
                dataTipoMemorando: tipo_memorando,
                dataTipoCarta: tipo_carta,
                dialog_correlativo: false,
                dataInciso: incisos,
            }
        },
        mounted() {
            this.getDependencias();
            this.getTipoDocumento();
            this.getEstados();
            this.getEncauzamiento();
            this.getAcumulacion();
            this.getExpediente();
            this.getResultado();
            this.edit(this.$route.params.id)
            // this.getNextNroDoc();
            this.model.fecha  = moment(Date.now()).format("DD-MM-YYYY")
        },
        methods: {
            edit(id) {
                axios.get('api/deposito/apelacion/remito/' + id + '/edit')
                    .then(async response => {
                        this.referencia = response.data
                        this.model.numero_emision_ref = response.data.numero_emision
                        this.model.id_reclamo_papeleta  = response.data.id_reclamo_papeleta
                        this.model.asunto = response.data.asunto
                        this.model.observacion = response.data.observacion
                        this.model.argumento = response.data.argumento
                        this.model.encauzamiento = response.data.encauzamiento
                        this.model.acumulacion = response.data.acumulacion
                        this.model.informe_abg = response.data.informe_abg
                        this.model.resultado = response.data.resultado
                        this.model.exp_copia = response.data.exp_copia
                        this.model.tipo_documento_id = response.data.tipo_documento_id
                        this.model.tipo = response.data.tipo
                        this.model.argumento_gerencia = response.data.argumento_gerencia

                        const valoresEstandar = ['FUNDADO','INFUNDADO','NULIDAD DE OFICIO','APELACION CON NULIDAD','IMPROCEDENTE POR EXTEMPORANEO','OTROS',''];
                        if (response.data.resultado && !valoresEstandar.includes(response.data.resultado)) {
                            this.resultadoOtros = true;
                        }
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
                        this.dataTipoDocumento = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },
            getEncauzamiento() {

                let Encauze = new Array(2);
                Encauze[0] = {"descripcion":"SI"};
                Encauze[1] = {"descripcion":"NO"};
                this.dataEncauzamiento = Encauze
            },
            getAcumulacion() {

            let Acumulacion = new Array(2);
            Acumulacion[0] = {"descripcion":"SI"};
            Acumulacion[1] = {"descripcion":"NO"};
            this.dataAcumulacion = Acumulacion
            },
            getExpediente() {

                let Expediente = new Array(2);
                Expediente[0] = {"descripcion":"ORIGINAL"};
                Expediente[1] = {"descripcion":"COPIA"};
                this.dataExpediente = Expediente

                },
            getResultado() {

                let Resultado = new Array(3);
                Resultado[0] = {"descripcion":"FUNDADO"};
                Resultado[1] = {"descripcion":"INFUNDADO"};
                Resultado[2] = {"descripcion":"NULIDAD DE OFICIO"};
                Resultado[3] = {"descripcion":"APELACION CON NULIDAD"};
                Resultado[4] = {"descripcion":"IMPROCEDENTE POR EXTEMPORANEO"};
                Resultado[5] = {"descripcion":"OTROS"};
                this.dataResultado = Resultado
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
                    let formData = new FormData();

                    // Agregamos todos los campos del model
                    for (const key in this.model) {
                        if (this.model.hasOwnProperty(key)) {
                            let value = this.model[key];
                            formData.append(key, value == null ? '' : value);
                        }
                    }

                    // Agregamos el archivo si existe
                    if (this.fileUpload) {
                        formData.append('archivo', this.fileUpload);
                    }

                    axios.post('api/deposito/apelacion/remito', formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data',
                        }
                    })
                    .then(response => {
                        this.$store.commit('util/showSnackbar', {}, { root: true });
                        this.$router.push({
                            name: 'app.apelacion.remito.edit',
                            params: {
                                id: response.data.numero_emision
                            }
                        });
                    })
                    .catch(e => {
                        if (e.response.status == 422) {
                            let errors = Object.values(e.response.data.error);
                            let errores = errors.flat();
                            alert(errores);
                        }
                    });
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
            onResultadoChange(value) {
                if (value === 'OTROS') {
                    this.resultadoOtros = true;
                    this.model.resultado = '';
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
            uploadFile() {


                const formData = new FormData();
                formData.append('file', this.fileUpload);
                formData.append('numero_emision', this.$route.params.id);

                this.loadingUpload = true;

                axios.post('api/deposito/apelacion/remito/uploadfile', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                })
                .then(response => {
                    this.loadingUpload = false;
                    this.$toast.success('Archivo subido correctamente!');
                    this.fileUpload = null; // Limpiamos el input después de subir
                })
                .catch(error => {
                    this.loadingUpload = false;
                    this.$toast.error('Error al subir el archivo.');
                });
            }
        }

    }
</script>

<style lang="scss" scoped>

</style>
