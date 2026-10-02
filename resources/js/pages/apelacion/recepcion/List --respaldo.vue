<template>
    <div>
        <v-card>
            <v-card-text class="py-0">  

                <!-- <cantidades :periodo="filters.periodo"></cantidades> -->

                 <v-row no-gutters>
                    <v-col cols="12" class="my-2">
                        <v-chip
                        class="ma-2"            
                        color="entidad"
                        label
                        text-color="white"
                        v-for="item in cantidades" :key="item.descripcion"
                        >
                        <v-icon left>
                            mdi-file-document-outline
                        </v-icon>
                        {{ item.cantidad  }} {{ item.descripcion }}
                        </v-chip>            
                    </v-col>
                </v-row>    

                <v-row no-gutters>
                    <v-col cols="12" sm="2">
                        <v-select hide-details  v-model="filters.periodo" :items="periodos"
                            label="Periodo" outlined
                            dense
                            clearable
                            >
                        </v-select>
                    </v-col>
                    <v-col cols="12" sm="3">
                        <v-text-field class="ml-1" hide-details clearable dense outlined label="Exp. administrativo" v-model="filters.nro_reclamo" @keyup.enter="consultar"></v-text-field>
                    </v-col>    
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

                   

                    <v-col cols="12" sm="1">
                        <div>
                            <div style="display: flex;">
                                <div style="width: 35px;height:15px;display: inline-flex;border: 2px solid rgba(173,255,168);border-radius: 4px;vertical-align: text-top;background-color: rgba(173,255,194,0.8);"></div>
                                <div> <span style="padding-left:5px">Cancelados</span></div>
                            </div>
                            <v-divider></v-divider>
                            <div style="display: flex;">
                                <div style="width: 35px;height:15px;display: inline-flex;border: 2px solid rgba(23,171,255);border-radius: 4px;vertical-align: text-top;background-color: rgba(23,171,255,0.2);"></div>
                                <div><span style="padding-left:5px">Prescritos</span></div>
                            </div>
                        </div>                      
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
                        <th>Exp. adm</th>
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
                    <tr v-for="(item,index ) in items" :key="item.numero_emision" :style="(item.reclamo_procesado)? 'background-color: ' + (item.reclamo_procesado.est_movimiento == '002' ? 'rgba(173,255,194,0.7)' : (item.reclamo_procesado.est_movimiento == '004') ? 'rgba(23,171,255,.2)' : ''):'' " >
                        <td>{{ from+index }}</td>
                        <td>
                            <v-btn    
                            v-if="item.destino.estado_id=='0'"                                                           
                                text
                                small
                                color="entidad"
                                :to="{name:'app.apelacion.recepcion.edit',params: { id: item.numero_emision }}"                                                                
                            >
                                EDIT.<v-icon>mdi-square-edit-outline</v-icon> 
                            </v-btn>
                            <v-btn   
                            v-if="item.destino.estado_id=='1'"                                                            
                                text
                                small
                                color="entidad"
                                :to="{name:'app.apelacion.recepcion.atender',params: { id: item.numero_emision }}"                                                                
                            >
                            ATEN.<v-icon>mdi-square-edit-outline</v-icon> 
                            </v-btn>   
                            <documento :item="item"></documento>  
                            <v-btn text color="error" class="ma-2 white--text" small
                                @click="verFiles(item)">
                                Esc.
                                <v-icon right dark>
                                    mdi-file-pdf-outline
                                </v-icon>
                                
                            </v-btn>                                                                         
                            <v-btn text color="green" class="ma-2 white--text" small
                                @click="ShowSeguimiento(item)">
                                Seg.
                                <v-icon right dark>
                                    mdi-text-search
                                </v-icon>
                            </v-btn>
                        </td>       

                        <td>{{ (item.reclamo_procesado)?item.reclamo_procesado.nro_reclamo:'' }}</td>
                        <td>{{ (item.reclamo_procesado)?item.reclamo_procesado.papeleta:'' }}</td>   
                        <td>{{ item.fecha }}</td>
                        <td>{{ (item.empleado_emisor)?item.empleado_emisor.nombre_completo:'S/R' }}</td>
                        <td>{{ item.tipo_documento.descripcion}}</td>  
                        <td>{{ item.numero_doc }}-{{ item.periodo }}-{{ item.sigla_doc }}</td>
                        <td>{{ item.destino.dependencia.descripcion }}</td>
                        <td>{{ item.asunto }}</td>
                        <td>{{ item.destino.estado.descripcion }}</td>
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
    import Documento from './../components/Documento.vue';        
    // import Cantidades from './../components/Cantidades.vue';
    import Seguimiento from './../components/Seguimiento.vue';
    import File from './../components/File.vue';

    export default {
        components: {
            Documento,                                
            // Cantidades,
            Seguimiento,
            File
        },
        data() {
            return {                
                filters: {
                    estado_id: '1',
                    periodo: null,
                },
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
                dialog:  false,
                numero_emision: null ,
                dialog_file: false, 
                periodos: [],   
                cantidades: []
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
            this.periodos = this.getNumbers(2021,new Date().getFullYear()+1)  
            this.filters.periodo = parseInt(moment(Date.now()).format("YYYY"))  
            this.getCantidades(); 
        },
        methods: {
            getNumbers:function(start,stop){
				return new Array(stop-start).fill(start).map((n,i)=>n+i);
			},
            consultar() {

                this.$store.commit('util/showLoader',null,{ root:true })

                let params = {
                    page: this.options.page,
                    per_page: this.options.itemsPerPage,
                    nro_reclamo: this.filters.nro_reclamo,                    
                    papeleta: this.filters.papeleta,
                    estado_id: this.filters.estado_id,
                    periodo: this.filters.periodo
                }
                axios.get('api/deposito/apelacion/destino',{params:params})
                    .then(response => {                        
                        this.$store.commit('util/hideLoader',null,{ root:true }) 
                        this.data = response.data.data
                        this.total = response.data.total
                        this.from = response.data.from
                        this.getCantidades();
                    })
                    .catch(error => {
                        this.$store.commit('util/hideLoader',null,{ root:true }) 
                    })
            },        
            getEstados() {
                let params = {
                    tabla: 'DESTINO'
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
            ShowSeguimiento(item){                              
                this.numero_emision = item.numero_emision
                this.dialog = true
            },
            verFiles(item){                                     
                this.numero_emision = item.numero_emision
                this.dialog_file = true
            },
            getCantidades() {
                let data = {
                    periodo: this.filters.periodo
                }                                
                axios.post('api/deposito/apelacion/remito/cantidades',data)
                    .then(response => {           
                        this.cantidades = response.data                                 
                    })
                    .catch(e => {
                       
                    });
            },
        }
    };
</script>

<style scoped>
</style>