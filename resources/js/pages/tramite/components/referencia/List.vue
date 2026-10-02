<template>
    <div>
        <v-card>
            <v-card-title>
                <v-row no-gutters>
                    <v-col cols="12" md="6"><span>Referencias adi.</span></v-col>
                    <v-col cols="12" md="6" class="d-flex justify-end">
                        <v-btn @click="agregar()" class="entidad" dark v-show="numero_emision">
                            Añadir
                            <v-icon right dark>mdi-file-plus-outline</v-icon>
                        </v-btn>
                    </v-col>
                </v-row>
            </v-card-title>
            <v-card-text>
                <v-simple-table v-if="data.length>0">
                    <template v-slot:default>
                        <thead>
                            <tr>                                
                                <th>Tipo</th>
                                <th>Documento</th>
                                <th v-show="numero_emision">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item ) in data" :key="item.id">
                               
                                <td>{{ item.tipo }}</td>
                                <td>{{ item.descripcion }}</td>
                                 <td v-show="numero_emision">
                                    <v-btn icon small color="error" @click="eliminar(item)">
                                        <v-icon>mdi-delete</v-icon>
                                    </v-btn>
                                </td>
                            </tr>
                        </tbody>

                    </template>
                </v-simple-table>

                <v-alert class="mt-2" dense type="info" v-else>
                    No hay registros.
                </v-alert>
            </v-card-text>
        </v-card>

        <v-dialog v-model="showFormAdd" max-width="50%" persistent>
            <v-card>
                <v-card-title>Buscar referencia</v-card-title>                
                <v-card-text>
                    <v-form v-model="validForm" ref="form" lazy-validation>

                        <v-row no-gutters>

                            <v-col cols="3">
                                <v-select v-model="model.tipo" :items="tipos"
                                    item-text="descripcion" item-value="id" label="Tipo" outlined dense
                                    :rules="rules" @change="getDocumentos()">
                                </v-select>
                            </v-col>
                            <v-col>
                                <v-autocomplete class="ml-1" outlined clearable label="Documento" :items="documentos"
                                                item-text="descripcion" item-value="id"
                                                v-model="model.numero_emision_ref" dense :rules="rules">
                                </v-autocomplete>
                            </v-col>
                         </v-row>                         
                    </v-form>
                   
                </v-card-text>
                <v-card-actions class="d-flex justify-space-between">
                    <v-btn @click="store()" color="entidad" dark>GRABAR
                                        </v-btn>                    
                    <v-btn color="black darken-1" outlined text @click="showFormAdd=false">Cancelar</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>

    export default {
        props: ['numero_emision'],       
        data() {
            return {
                showFormAdd: false,
                data: [],
                validForm: false,
                rules: [v => !!v || "*"],
                model: {
                    numero_emision_ref: null,
                    numero_emision: null,
                    tipo: 'T'
                },                        
                tipos: [
                    {id:'T',descripcion:'TRAMITE'},
                    {id:'A',descripcion:'APELACION'},
                ],      
                documentos: []      
            }
        },
        computed: {},
        mounted() {
            this.index();                  
        },
        methods: {
            index() {
                let params = {
                    numero_emision: this.numero_emision
                }
                axios.get('api/tramite/referencia-adicional', {
                        params: params
                    })
                    .then(response => {
                        this.data = response.data
                    })
                    .catch(error => {})
            },
            store(){                

                this.model.numero_emision = this.numero_emision

                if (this.$refs.form.validate()) {

                    axios.post('api/tramite/referencia-adicional',this.model)
                    .then(response=>{
                        this.index();
                        this.showFormAdd = false
                    })
                    .catch(e=>{

                    });
                }
            },
            eliminar(item){
                axios.delete('api/tramite/referencia-adicional/'+item.id)
                .then(response => {                    
                    this.$store.commit('util/showSnackbar', {}, { root: true }) 
                    this.index();
                })
                .catch(e => {
                    console.log(e)
                })
            },
            getDocumentos(){
                let params = {
                    tipo: this.model.tipo
                }
                axios.get('api/tramite/referencia-adicional/buscar', {
                        params: params
                    })
                    .then(response => {
                        this.documentos = response.data
                    })
                    .catch(error => {})
            },
            agregar(){
                this.getDocumentos();
                this.showFormAdd  = true
            }
        }
    };
</script>

<style scoped>
</style>