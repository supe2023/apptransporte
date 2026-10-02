<template>
    <div>
        <v-card>

            <v-card-text>
                <v-row>
                    <v-col cols="12" sm="2">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="Papeleta" v-model="filters.papeleta" @keyup.enter="consultar"></v-text-field>
                    </v-col>  
                    <v-col cols="12" sm="2">
                        <v-select
                            v-model="filters.estado_id"
                            :items="dataEstados"
                            outlined                                        
                            label="Estado"                                        
                            dense
                            required
                            item-value="id"
                            item-text="descripcion"
                            clearable
                            class="ml-1"
                            @change="consultar"
                        ></v-select>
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
                        <th>Papeleta</th>
                        <th>Fecha</th>
                        <th>Remitente</th>
                        <th>Tipo doc.</th>   
                        <th>N° documento</th> 
                        <th>Destinatario</th> 
                        <th>Asunto</th>     
                        <th>Estado</th>                        
                    </tr>
                </thead>
            </template>

            <template v-slot:body="{ items }">
                <tbody>
                    <tr v-for="(item,index ) in items" :key="item.numero_emision">
                        <td>{{ from+index }}</td>
                        <td>
                            <v-btn        
                                v-if="(item.estado_id=='2' || item.dependencia_id=='00003' || item.dependencia_id=='00002') || (item.estado_id=='5' && item.dependencia_id=='00001')"                                                       
                                text small color="entidad" :to="{name:'app.nulidad.enviados.edit',params: { id: item.numero_emision }}" > EDIT.<v-icon>mdi-square-edit-outline</v-icon> 
                            </v-btn>

                           <!--  <v-btn        
                                v-if="dependencia == '00001'"                                                       
                                text small color="entidad" :to="{name:'app.nulidad.enviados.edit',params: { id: item.numero_emision }}" > ATEN.<v-icon>mdi-square-edit-outline</v-icon> 
                            </v-btn> -->
                          
                            <documento :item="item"></documento>   
                            <v-btn text color="error" class="ma-2 white--text" small
                                @click="verFiles(item)">
                                Esc.
                                <v-icon right dark>
                                    mdi-file-pdf-outline
                                </v-icon>
                            </v-btn>
                            <!-- <v-btn text color="green" class="ma-2 white--text" small
                                @click="verSeguimientos(item)">
                                Seg.
                                <v-icon right dark>
                                    mdi-text-search
                                </v-icon>
                            </v-btn> -->                             
                        </td>  
                        <td>{{ (item.nulidad_proceso_papeleta)?item.nulidad_proceso_papeleta.papeleta:'' }}</td>
                 
                        <td>{{ item.fecha }}</td>
                    <td>{{ (item.empleado_emisor)?item.empleado_emisor.nombre_completo:'S/R' }}</td>

               <!--    <td>{{ (item.destino.empleado_destino)?item.destino.empleado_destino.nombre_completo:'S/R' }}</td>-->
                       
                        <td>{{ item.tipo_documento.descripcion }}</td>  
                        <td>{{ item.numero_doc }}-{{ item.periodo }}-{{ item.sigla_doc }}</td>
                     <!--   <td>{{ item.destino.dependencia.descripcion }}</td>
                        <td>{{ item.asunto }}</td>
                        <td>{{ item.destino.estado.descripcion }}</td>-->

                        <td>{{ item.destino.dependencia.descripcion }}</td>
                        <td>{{ item.asunto }}</td>
                        <td>{{ item.estado.descripcion }}</td>

                    </tr>
                </tbody>
            </template>
        </v-data-table>

        <v-alert class="mt-2" dense type="info" v-else>
            No hay resultados para su busqueda.
        </v-alert>                         


    <!-- seguimiento -->
        <seguimiento
        :dialog="dialog"
        @close="dialog=false"
        :numero_emision="numero_emision"
        v-if="dialog"
        ></seguimiento>        


    <!-- archivos -->
        <file
        :dialog="dialog_file"
        @close="dialog_file=false"
        :numero_emision="numero_emision"
        v-if="dialog_file"
        ></file>              

    </div>
</template>

<script>    
    import Documento from  './../components/Documento.vue';        
    import Seguimiento from './../components/Seguimiento.vue';
    import File from './../components/File.vue';

    export default {        
        components:{
            Documento,                        
            Seguimiento,
            File
        },      
        data() {
            return {                
                filters: {},
                data: [],
                total: 0,
                from: 0,
                options: {
                   'items-per-page': 20
                },                
                headers: [],                
                rowsPerPageItems:{
                    'items-per-page-options': [20,15]
                },
                dataEstados: [],
                dialog: false,
                numero_emision: null,
                dialog_file: false,   
                dependencia: null                                                                     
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
            this.getEstados();
            this.getDependencia(); 
        },
        methods: {
            consultar() {

                this.$store.commit('util/showLoader',null,{ root:true })

                let params = {
                    page: this.options.page,
                    per_page: this.options.itemsPerPage,
                    nro_reclamo: this.filters.nro_reclamo,                            
                    papeleta: this.filters.papeleta,
                    estado_id: this.filters.estado_id
                }
                axios.get('api/deposito/nulidad/enviados',{params:params})
                    .then(response => {                        
                        this.$store.commit('util/hideLoader',null,{ root:true }) 
                        this.data = response.data.data
                        this.total = response.data.total
                        this.from = response.data.from
                    })
                    .catch(error => {
                        this.$store.commit('util/hideLoader',null,{ root:true }) 
                    })
            }, 
            getEstados() {
                let params = {
                    tabla: 'REMITO_NULIDAD'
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
            verSeguimientos(item){                              
                this.numero_emision = item.numero_emision
                this.dialog = true
            },           
            verFiles(item){                                     
                this.numero_emision = item.numero_emision
                this.dialog_file = true
            }, 
             getDependencia() {
                let data = {
                    dependencia: '00001'
                };
                 axios.post('api/deposito/nulidad/recibidos/dependencia',data)
                    .then(response => {           
                        this.dependencia = response.data;                             
                    })
                    .catch(e => {
                       
                    });
            },           
        }
    };
</script>

<style scoped>
</style>