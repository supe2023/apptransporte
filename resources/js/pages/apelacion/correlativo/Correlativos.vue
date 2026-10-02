<template>
    <div>
        <v-card>
            <v-card-text>    
                <v-row>
                    <v-col cols="12">
                        <v-btn @click="create()" class="entidad" dark>
                            NUEVO
                            <v-icon right dark>mdi-file-plus-outline</v-icon>
                        </v-btn>
                    </v-col>
                </v-row>
                <v-divider></v-divider>           
                <v-row>
                    <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="Número" v-model="filters.numero_doc" @keyup.enter="consultar"></v-text-field>
                    </v-col>    
                    <v-col cols="12" sm="4">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="Asunto" v-model="filters.asunto" @keyup.enter="consultar"></v-text-field>
                    </v-col>  
                    <v-col cols="12" sm="3">
                        <v-autocomplete
                            v-model="filters.sub_tipo_documento_id"
                            :items="dataSubTipoDocumento"
                            outlined                                        
                            label="Tipo"                                        
                            dense
                            required
                            item-value="id"
                            item-text="descripcion"
                            clearable
                            class="ml-1"
                            @change="consultar"
                        ></v-autocomplete>
                    </v-col>                              
                    <v-col cols="12" sm="2">
                        <v-btn class="ml-1" color="entidad" dark @click="consultar">Buscar</v-btn>                         
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>

        <v-data-table v-if="data.length>0" :headers="headers" :items="data" :options.sync="options"
            :server-items-length="total" dense hide-default-header :footer-props="rowsPerPageItems">
            <template v-slot:header="{ props: { headers } }">
                <thead>
                    <tr>                       
                        <th>#</th>
                        <th>Acciones</th>
                        <th>Tipo</th>
                        <th>Número</th>
                        <th>Fecha</th>
                        <th>Asunto</th>                                              
                    </tr>
                </thead>
            </template>

            <template v-slot:body="{ items }">
                <tbody>
                    <tr v-for="(item,index ) in items" :key="item.id">
                        <td>{{ index+1 }}</td>
                        <td>
                            <v-btn                                
                                text
                                small
                                color="entidad" 
                                @click="seleccionar(item)"                                                                                               
                            >
                                SELECT.<v-icon>mdi-import</v-icon> 
                            </v-btn>
                             <v-btn                                
                                text
                                small
                                color="entidad" 
                                @click="edit(item)"                                                                                               
                            >
                                EDIT.<v-icon>mdi-square-edit-outline</v-icon> 
                            </v-btn>                                                                                                                                 
                        </td>                     
                        <td>{{ item.sub_tipo_documento.descripcion }}</td>
                        <td>{{ item.numero_doc }}</td>   
                        <td>{{ item.fecha }}</td>
                        <td>{{ item.asunto }}</td>                        
                    </tr>
                </tbody>
            </template>
        </v-data-table>

        <v-alert class="mt-2" dense type="info" v-else>
            No hay resultados para su busqueda.
        </v-alert>

         <v-dialog v-model="showLoader" persistent width="300" style="z-index:9999999">
            <v-card dark>
                <v-card-text>
                    Por favor espere...
                    <v-progress-linear indeterminate color="white" class="mb-0"></v-progress-linear>
                </v-card-text>
            </v-card>
        </v-dialog>   

        <v-dialog
            v-model="dialog_registrar"
            max-width="60%"
        >
            <v-card>
            <v-card-title>
                <span>Registrar</span>                        
            </v-card-title>
            <v-card-text>
                <create @store="store()"></create>
            </v-card-text>            
            <v-card-actions>
            <v-spacer></v-spacer>                      
            <v-btn color="black darken-1" outlined text @click="dialog_registrar=false">Cancelar</v-btn>
            </v-card-actions>
            </v-card>
        </v-dialog>

        <v-dialog
            v-model="dialog_actualizar"
            max-width="60%"
        >
            <v-card>
            <v-card-title>
                <span>Actualizar</span>                        
            </v-card-title>
            <v-card-text>
                <edit @update="update()" :item="item"></edit>
            </v-card-text>            
            <v-card-actions>
            <v-spacer></v-spacer>                      
            <v-btn color="black darken-1" outlined text @click="dialog_actualizar=false">Cancelar</v-btn>
            </v-card-actions>
            </v-card>
        </v-dialog>

    </div>
</template>

<script>            
    import Create  from './Create.vue'
    import Edit  from './Edit.vue'
    export default {  
        components:{
            Create,
            Edit
        },
        data() {
            return {                
                filters: {},
                data: [],
                total: 0,
                options: {},
                showLoader: false,
                headers: [],                
                rowsPerPageItems:{
                    'items-per-page-options': [5,10,15]
                },        
                dataSubTipoDocumento: [],
                dialog_registrar:  false,
                dialog_actualizar:  false,
                numero_emision: null ,
                item: {}                                                   
            }
        },
        watch: {
            options: {
                handler() {
                    this.consultar()
                },
                deep: true,
            },
        },
        computed: {},
        mounted() {            
            this.consultar();  
            this.getSubTipoDocumento();          
        },
        methods: {
            consultar() {

                this.showLoader = true

                let params = {
                    page: this.options.page,
                    per_page: this.options.itemsPerPage,
                    sub_tipo_documento_id: this.filters.sub_tipo_documento_id,                    
                    numero_doc: this.filters.numero_doc,
                    asunto: this.filters.asunto,
                    disponible: true
                }
                axios.get('api/deposito/apelacion/correlativo',{params:params})
                    .then(response => {                        
                        this.showLoader = false
                        this.data = response.data.data
                        this.total = response.data.total
                    })
                    .catch(error => {
                        this.showLoader = false
                    })
            },
            getSubTipoDocumento() {
                let params = {
                    tipo_documento_id: '003'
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
            create(){
                this.dialog_registrar = true
            },
            store(){
                this.dialog_registrar = false
                this.consultar()
            },
            edit(item){
                this.dialog_actualizar = true
                this.item = item                
            },
            update(){
                this.dialog_actualizar = false
                this.item = {}
                this.consultar()
            },
            seleccionar(item){
                this.$emit('seleccionar',item)
            }
        }
    };
</script>

<style scoped>
</style>