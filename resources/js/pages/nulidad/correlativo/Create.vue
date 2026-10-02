<template>
    
    <v-form v-model="validForm" ref="form" lazy-validation>        
        <v-row>
            <v-col cols="12">
                <v-row no-gutters>
                    <!-- <v-col cols="12" md="3">
                        <v-select v-model="model.tipo_documento_id" :items="dataTipoDocumento"
                            item-text="descripcion" item-value="id" label="Documento" outlined dense
                            :rules="rules">
                        </v-select>
                    </v-col>                    -->
                    <v-col cols="12" md="6" class="pl-1">
                        <v-select v-model="model.sub_tipo_documento_id" :items="dataSubTipoDocumento"
                            item-text="descripcion" item-value="id" label="Tipo" outlined dense
                            :rules="rules">
                        </v-select>
                    </v-col>
                    <v-col cols="12" md="3" class="pl-1">
                        <v-text-field v-model="model.numero_doc" label="N° documento" outlined dense
                            :rules="rules"></v-text-field>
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
                            v-model="model.asunto" :rules="rules"></v-textarea>
                    </v-col>
                </v-row>                
            </v-col>            
        </v-row>
        <v-row>
            <v-col xs12 class="d-flex justify-space-between">
                <v-btn @click="store()" color="entidad" dark>GRABAR
                </v-btn>               
            </v-col>
        </v-row>
    </v-form>                
</template>

<script>
    export default {        
        data() {
            return {
                validForm: false,
                rules: [v => !!v || "*"],                
                dataTipoDocumento: [],                
                model: {                    
                    tipo_documento_id: '003',
                    numero_doc: null,
                    asunto: null,
                    observacion: null,                    
                    sub_tipo_documento_id: null
                },                       
                dataSubTipoDocumento: [],                
            }
        },
        async mounted() {
            await this.getTipoDocumento();    
            await this.getSubTipoDocumento();                  
            this.getNextNroDoc();
            this.model.fecha  = moment(Date.now()).format("DD-MM-YYYY")
        },
        methods: {                     
            getTipoDocumento() {
                axios.get('api/deposito/apelacion/tipoDocumentoDependencia')
                    .then(response => {
                        this.dataTipoDocumento = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })
            },            
            store() {
                if (this.$refs.form.validate()) {
                    axios.post('api/deposito/apelacion/correlativo', this.model)
                        .then(response => {
                            this.$emit('store')
                        })
                        .catch(e => {
                            console.log(e)
                        })
                }
            },
            getNextNroDoc(){                                   
                axios.post('api/deposito/apelacion/correlativo/nextNroDoc', this.model)
                    .then(response => {                    
                        this.model.numero_doc = response.data
                    })
                    .catch(e => {
                        console.log(e)
                    })                                            
            },
            getSubTipoDocumento() {
                let params = {
                    tipo_documento_id: this.tipo_documento_id
                }
                
                axios.get('api/deposito/apelacion/subTipoDocumento', {
                        params: params
                    })
                    .then(response => {
                        this.dataSubTipoDocumento = response.data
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