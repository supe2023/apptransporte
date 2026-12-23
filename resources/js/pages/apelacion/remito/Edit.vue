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
                                                :rules="rules">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="3" class="pl-1" v-if="model.tipo_documento_id=='003'">
                                            <v-select v-model="model.tipo" :items="dataTipoResolucion"
                                                item-text="descripcion" item-value="id" label="Tipo" outlined dense
                                                :rules="rules">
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
                                        <v-col cols="12" md="3" class="pl-1" v-if="model.tipo_documento_id!='004'">
                                            <v-text-field v-model="model.numero_doc" label="N° documento" outlined dense
                                            ></v-text-field>
                                        </v-col>
                                        <v-col cols="12" md="3" class="pl-1">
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

                                        <v-col cols="12" md="6" class="pl-1" v-if="model.tipo_documento_id=='006'">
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
                                        <v-col cols="12" md="6"  v-if="model.tipo_documento_id=='001'">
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
                                                outlined dense v-mask="'##-##-####'" hint="dia-mes-año">
                                            </v-text-field>
                                        </v-col>
                                    </v-row>

                                    <v-row no-gutters v-if="model.tipo_documento_id=='005' || model.tipo_documento_id=='007' || model.tipo_documento_id=='008'" align="center">
                                        <v-col cols="12" md="12" class="d-flex align-center mb-4">
                                            <v-file-input
                                            v-model="model.archivo"
                                            label="Subir Archivo PDF"
                                            accept=".pdf"
                                            dense
                                            outlined
                                            :rules="fileInputRules"
                                            class="flex-grow-1"
                                            ></v-file-input>

                                            <span v-if="model.ruta_res_fisico" class="ml-4 text-caption">
                                                Archivo actual: {{ model.ruta_res_fisico }}
                                            </span>


                                        </v-col>
                                    </v-row>

                                    <v-row no-gutters>
                                        <v-col cols="12" md="6" v-if="model.tipo_documento_id=='001' || model.tipo_documento_id=='002'">
                                            <v-select v-model="model.dependencia_id" :items="dataDependencia"
                                                item-text="descripcion" item-value="id" label="Destino" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>
                                        <v-col cols="12" md="4" class="pl-1" v-if="model.tipo_documento_id=='001' || model.tipo_documento_id=='002'">
                                            <v-select  disabled v-model="model.estado_id" :items="dataEstados"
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
                                            <antecedente-tree :numero_emision="model.numero_emision" v-if="model.numero_emision"></antecedente-tree>
                                        </v-card-text>
                                    </v-card>

                                    <list :numero_emision="model.numero_emision" :id_reclamo_papeleta="model.id_reclamo_papeleta" class="mt-2" v-if="model.numero_emision"></list>

                                </v-col>
                            </v-row>
                            <v-row>
                                <v-col xs12 class="d-flex justify-space-between">
                                    <v-btn @click="update()" color="entidad" dark>GRABAR
                                    </v-btn>
                                    <v-btn @click="emitir()" color="entidad" dark>{{ (model.tipo_documento_id=='003' || model.tipo_documento_id=='005')?'FINALIZAR':'ENVIAR' }}
                                    </v-btn>
                                    <v-btn outlined @click="$router.push({name:'app.apelacion.remito'})" color="entidad"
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
    import { tipo_resolucion } from './../../../services/tipo_resolucion.service';
    import { tipo_informe } from './../../../services/tipo_informe.service';
    import { tipo_memorando } from './../../../services/tipo_memorando.service';
    import { tipo_carta } from './../../../services/tipo_carta.service';
    import { incisos } from './../../../services/incisos.service';
    import AntecedenteTree from '../components/antecedente/AntecedenteTree.vue';
    import Documento from './../components/Documento.vue';
    import List from './expediente/List.vue';

    export default {
        components:{
            AntecedenteTree,
            Documento,
            List
        },
        data() {
            return {
                validForm: false,
                rules: [v => !!v || "*"],
                dataDependencia: [],
                dataTipoDocumento: [],
                dataEncauzamiento:[],
                dataAcumulacion:[],
                dataResultado:[],
                dataEstados: [],
                dataExpediente:[],
                model: {},
                resultadoOtros: false,
                dataTipoResolucion: tipo_resolucion,
                dataTipoInforme: tipo_informe,
                dataTipoMemorando: tipo_memorando,
                dataTipoCarta: tipo_carta,
                dataInciso: incisos,
                fileUpload: null,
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
        },
        methods: {
            edit(id) {
                axios.get('api/deposito/apelacion/remito/' + id + '/edit')
                    .then(async response => {
                        this.model = response.data
                        this.model.dependencia_id = response.data.destino.dependencia_id

                        // Formatear fechadescargo si existe
                        if (this.model.fechadescargo) {
                            this.model.fechadescargo = this.formatDateToView(this.model.fechadescargo)
                        }

                        const valoresEstandar = ['FUNDADO','INFUNDADO','NULIDAD','NULIDAD DE OFICIO','APELACION CON NULIDAD','IMPROCEDENTE POR EXTEMPORANEO','OTROS',''];
                        if (this.model.resultado && !valoresEstandar.includes(this.model.resultado)) {
                            this.resultadoOtros = true;
                        }
                    })
                    .catch(error => {
                        console.log(error)
                    })
            },
            update() {
                let self = this;
                if (self.$refs.form.validate()) {

                    let formData = new FormData();

                    // Agregar todos los campos del modelo al FormData
                    for (let key in this.model) {
                        if (this.model[key] !== null && this.model[key] !== undefined) {
                            formData.append(key, this.model[key]);
                        }
                    }

                    // Adjuntar el archivo solo si se cargó uno nuevo
                    if (this.model.archivo) {
                        formData.append('archivo', this.model.archivo);
                    }


                    axios.post(`api/deposito/apelacion/remito/${this.model.numero_emision}?_method=PUT`, formData, {
                        headers: {'Content-Type': 'multipart/form-data'} })
                        .then(response => {
                            this.$store.commit('util/showSnackbar', {}, { root: true })
                        })
                        .catch(e => {
                            if (e.response.status == 422) {

                                let errors = Object.values(e.response.data.error);
                                let errores = errors.flat();
                                alert(errores)
                            }
                        });
                }
            },
            emitir() {
                let self = this;
                if (self.$refs.form.validate()) {
                    axios
                        .post('api/deposito/apelacion/remito/emitir', this.model)
                        .then(response => {
                            this.$store.commit('util/showSnackbar', {}, { root: true })
                            this.$router.push({
                                path: "/app/apelacion/remito/"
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
                Resultado[2] = {"descripcion":"NULIDAD"};
                Resultado[3] = {"descripcion":"NULIDAD DE OFICIO"};
                Resultado[4] = {"descripcion":"APELACION CON NULIDAD"};
                Resultado[5] = {"descripcion":"IMPROCEDENTE POR EXTEMPORANEO"};
                Resultado[6] = {"descripcion":"OTROS"};
                this.dataResultado = Resultado
            },
            onResultadoChange(value) {
                if (value === 'OTROS') {
                    this.resultadoOtros = true;
                    this.model.resultado = '';
                }
            },
            getNextNroDoc(){
                if(this.model.tipo_documento_id=='003'){
                    axios.post('api/deposito/apelacion/remito/nextNroDoc', this.model)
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
            formatDateToView(dateString) {
                // Convierte de YYYY-MM-DD a DD-MM-YYYY
                if (!dateString) return '';
                
                // Si la fecha viene como datetime (YYYY-MM-DD HH:MM:SS), extraer solo la fecha
                const datePart = dateString.split(' ')[0];
                
                const [year, month, day] = datePart.split('-');
                return `${day}-${month}-${year}`;
            }
        },
        computed: {
            fileInputRules() {
                return [
                    v => {
                        // Si NO hay archivo cargado nuevo ni archivo ya guardado, marcar como requerido
                        if (!v && !this.model.ruta_res_fisico) {
                        return 'Debe seleccionar un archivo';
                        }
                        return true;
                    },
                    v => {
                        // Validar tamaño solo si hay un archivo subido
                        if (v && v.size > 5 * 1024 * 1024) {
                        return 'El archivo debe ser menor a 5MB';
                        }
                        return true;
                    }
                ];
            }
        }

    }
</script>

<style lang="scss" scoped>

</style>
