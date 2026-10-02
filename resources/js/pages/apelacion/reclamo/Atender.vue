<template>
    <div>
        <v-row>
            <v-col cols="12" class="pt-0">
                <v-card>
                    <v-card-text>
                        <v-form v-model="validForm" ref="form" lazy-validation>
                            <v-row no-gutters class="py-2">
                                <p class="title font-weight-bold mb-0">Derivar</p>
                            </v-row>

                            <v-row>
                                <v-col cols="12" md="8">
                                    <v-row no-gutters>
                                        <v-col cols="12" md="4">
                                            <v-select disabled v-model="model.tipo_documento_id" :items="dataTipoDocumento"
                                                item-text="descripcion" item-value="id" label="Documento" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>                                       
                                        <v-col cols="12" md="4" class="pl-1">
                                            <v-text-field disabled v-model="model.fecha" label="Fecha" type="text" :rules="rules"
                                                required outlined dense v-mask="'##-##-####'" hint="dia-mes-año"
                                                persistent-hint>
                                            </v-text-field>
                                        </v-col>                                       
                                    </v-row>
                                    <v-row no-gutters>
                                        <v-col cols="12">
                                            <v-textarea name="input-7-1" outlined label="Asunto" auto-grow
                                                v-model="model.asunto" :rules="rules"></v-textarea>
                                        </v-col>
                                    </v-row>
                                    <v-row no-gutters>
                                        <v-col cols="12" md="6">
                                            <v-select v-model="model.dependencia_id" :items="dataDependencia"
                                                item-text="descripcion" item-value="id" label="Destino" outlined dense
                                                :rules="rules">
                                            </v-select>
                                        </v-col>                                        
                                    </v-row>
                                </v-col>                                
                            </v-row>
                            <v-row>
                                <v-col xs12 class="d-flex justify-space-between">
                                    <v-btn @click="store()" color="entidad" dark>ENVIAR
                                    </v-btn>
                                    <v-btn outlined @click="$router.push({name:'app.apelacion.reclamo.pendiente'})" color="entidad"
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
    export default {        
        data() {
            return {
                validForm: false,
                rules: [v => !!v || "*"],
                dataDependencia: [],
                dataTipoDocumento: [],
                dataEstados: [],
                model: {
                    estado_id: '0',
                    tipo_documento_id: '004',
                    numero_emision_ref: null,
                    id_reclamo_papeleta: null,                    
                    dependencia_id: '00003',
                    asunto: 'DERIVADO'
                },      
                referencia: null,     
            }
        },
        mounted() {
            this.getDependencias();
            this.getTipoDocumento();
            this.getEstados();
            this.model.id_reclamo_papeleta = this.$route.params.id
            this.model.fecha  = moment(Date.now()).format("DD-MM-YYYY")
        },
        methods: {
            store() {
                if (this.$refs.form.validate()) {
                    axios.post('api/deposito/apelacion/reclamo/procesado/emitir', this.model)
                        .then(response => {
                            this.$store.commit('util/showSnackbar', {}, { root: true }) 
                            this.$router.push({
                                name: 'app.apelacion.reclamo.pendiente'                               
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
        }

    }
</script>

<style lang="scss" scoped>

</style>