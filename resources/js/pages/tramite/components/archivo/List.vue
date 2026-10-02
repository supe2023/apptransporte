<template>
    <div>
        <v-card>
            <v-card-title>
                <v-row no-gutters>
                    <v-col cols="12" md="6"><span>Archivos</span></v-col>
                    <v-col cols="12" md="6" class="d-flex justify-end">
                        <v-btn @click="agregar()" class="entidad" dark>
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
                                <th>Descripción</th>
                                <th>Archivo</th>
                                <th v-show="numero_emision">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item ) in data" :key="item.id">
                               
                                <td>{{ item.descripcion }}</td>
                                <td><a :href="item.url" target="_blank"><v-icon right dark style="color:red">mdi-file-pdf-box</v-icon></a></td>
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

        <v-dialog v-model="showFormAdd" max-width="70%" persistent>
            <v-card>
                <v-card-title>Adjunto</v-card-title> 

                <v-card-text>

                    <v-form v-model="validForm" ref="form" lazy-validation>
                        <v-row no-gutters>
                            <v-col cols="3">
                                 <v-select v-model="model.tipo" :items="dataTipo"
                                    item-text="descripcion" item-value="id" label="Tipo" outlined dense
                                    :rules="rules">
                                </v-select>
                            </v-col>
                            <v-col cols="6" class="pl-1">
                                 <v-text-field dense
                                outlined label="Descripción" v-model="model.descripcion">
                            </v-text-field>
                            </v-col>
                            <v-col cols="3" class="pl-1">
                               <v-file-input :rules="rules" dense
                                    outlined label="Archivo" v-model="model.file" class="mb-1" show-size accept=".pdf">
                                </v-file-input>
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
                    numero_emision: null,   
                    tipo: 1,    
                    descripcion: null,
                    file: null,
                },        
                dataTipo: [
                    {'id':1,'descripcion':'PRINCIPAL'},
                    {'id':2,'descripcion':'ANEXO'},
                ]                                                 
            }
        },
        computed: {},
        mounted() {
            this.model.numero_emision = this.numero_emision
            this.index();                  
        },
        methods: {
            index() {
                let params = {
                    numero_emision: this.numero_emision
                }
                axios.get('api/tramite/archivo', {
                        params: params
                    })
                    .then(response => {
                        this.data = response.data
                    })
                    .catch(error => {})
            },
            store(){                
               
                if (this.$refs.form.validate()) {

                    let formData = new FormData();

                    formData.append("tipo", this.model.tipo);
                    formData.append("numero_emision", this.model.numero_emision);
                    formData.append("descripcion", this.model.descripcion||'');
                    formData.append("file", this.model.file);

                    axios.post('api/tramite/archivo',formData)
                    .then(response=>{
                        this.index();
                        this.showFormAdd = false
                    })
                    .catch(e=>{

                    });
                }
            },
            eliminar(item){

                if (confirm("Está seguro de eliminar este registro") == true) {
                    axios.delete('api/tramite/archivo/'+item.id)
                    .then(response => {                    
                        this.$store.commit('util/showSnackbar', {}, { root: true }) 
                        this.index();
                    })
                    .catch(e => {
                        console.log(e)
                    })
                }
                
            },            
            agregar(){                
                this.showFormAdd  = true
            }
        }
    };
</script>

<style scoped>
</style>