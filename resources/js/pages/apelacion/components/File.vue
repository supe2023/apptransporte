<template>
    <v-row justify="center">
      <v-dialog v-model="dialog" scrollable  max-width="80%" persistent >
        <template v-slot:activator="{ props }">
          <v-btn color="primary" v-bind="props" >
            Open Dialog
          </v-btn>
        </template>
        
        <v-card>
          <v-toolbar  color="entidad"><span style="color:white">LISTADO DE ARCHIVOS   -   {{ valorpapeleta }} </span> </v-toolbar >
          <v-divider></v-divider>
          <v-card-text>
            <div v-for="(item,index) in data" :key="index">
                <div v-if="item.exist && item.type=='PDF'">
                    <v-layout row >
                        <v-flex xs1></v-flex>
                        <v-flex xs3 style="margin: auto;font-size: 24px;color: black;">    {{  item.name }}    </v-flex>
                        <v-flex xs7>    <iframe height="600px" width="100%" :src="`${item.file}`" ></iframe>    </v-flex>
                        <v-flex xs1></v-flex>
                    </v-layout>
                </div>
                <div v-else-if="item.exist && item.type=='API'">
                    <v-layout row >
                        <v-flex xs1></v-flex>
                        <v-flex xs3 style="margin: auto;font-size: 24px;color: black;">    {{  item.name }}    </v-flex>
                        <v-flex xs7>    <embed height="600px" width="100%" type="application/pdf" :src="`data:application/pdf;base64,${item.file}`" />    </v-flex>
                        <v-flex xs1></v-flex>
                    </v-layout>
                </div>
            </div>
            </v-card-text>
          <v-divider></v-divider>        
          <v-card-actions>
            <v-btn depressed outlined @click="$emit('close')">Cerrar</v-btn>
            <!-- <v-btn color="green" class="ma-2 white--text" @click="filesAcumulado()">
                    ver acumulado
                </v-btn> -->
           </v-card-actions>
        </v-card>
      </v-dialog>
    </v-row>
  </template>

<script>
    //API PARA LA SOLICITUD DE RESOLUCION
     async function getApiFile(id_resolucion){         
       // let Resolucion_postman='https://backpk3dev.municallao.gob.pe/api/consultapapeleta/resolucion-sancion-solo/pdf?ID_RESOLUCION='+id_resolucion;
        var requestOptions = {
                method: 'GET',
                redirect: 'follow'
                };
         let resp = {};
         await fetch("https://backpk3.municallao.gob.pe/api/consultapapeleta/resolucion-sancion-solo/pdf?ID_RESOLUCION="+id_resolucion, requestOptions)
                .then(response => response.json())
                .then((result) =>{
                    resp = result.data                  
                } )
                .catch((error) => {
                    console.log(error.response.data)                
                });  
 
         return resp;
     }
      //API PARA LA PAPELETA
     async function getApiPapeletas(id_papeleta){
            var requestOptions = {
                method: 'GET',
                redirect: 'follow'
                };
                let resp = {};
      await fetch("https://cors.eu.org/https://pagopapeletascallao.pe/wp-admin/admin-ajax.php?action=callaoctc_autorize_detalle&nroPapeleta="+id_papeleta, requestOptions)
                .then(response => response.json())
                .then((result) =>{
                    resp = result.data
                } )
                .catch(error => console.log('error', error));      
        return resp
     }
      //API PARA LOS IFIS
      async function getApiIFI(id_informe_instruccion){
            var requestOptions = {
                method: 'GET',
                redirect: 'follow'
                };
                let resp = {};
      await fetch("https://backpk3.municallao.gob.pe/api/consultapapeleta/informe-instruccion-solo/pdf?ID_INFORME_INSTRUCCION="+id_informe_instruccion, requestOptions)
                .then(response => response.json())
                .then((result) =>{
                    resp = result.data                  
                } )
                .catch((error) => {
                    console.log(error)
                
                });      
        return resp
     }
    export default {
        props: ['numero_emision','dialog','id_resolucions','idPapeleta','id_informe_instruccion'],
        data() {
            return {
                data: [],
                valorpapeleta:null, 
             
            }
        },
        watch: {
            options: {
                handler() {
                    this.getFiles()
                },
                deep: true,
            },
        },
        mounted() {
            this.getFiles()
            this.valorpapeleta=this.idPapeleta
        },

        methods: {            
            async getFiles2(rptApiResolucion,rptApiPapeleta,rptApiIFI){
                let data = { numero_emision: this.numero_emision  }
                data = {...data, respuesta: rptApiResolucion , idpapeleta:rptApiPapeleta,ApiIFI:rptApiIFI}; 
                console.log("data----",data);
                await axios.post('api/deposito/apelacion/remito-files', data).then(response => {
                    this.$store.commit('util/hideLoader',null,{ root:true }) 
                    this.data = response.data}).catch(e => {    });

            },            
            async getFiles() {

                this.$store.commit('util/showLoader',null,{ root:true })
                
                          
                
                // VALIDACION PARA LAS PAPELETAS
                let id_papeleta = this.idPapeleta
                let rptApiPapeleta
                if(id_papeleta && id_papeleta!=0){                
                    rptApiPapeleta = await getApiPapeletas(id_papeleta);
                }else{
                    rptApiPapeleta=0
                }
                
                // VALIDACION PARA LOS IFIS
                let id_informe_instruccion= this.id_informe_instruccion   
                let rptApiIFI  
                if(id_informe_instruccion && id_informe_instruccion!=0){                
                    rptApiIFI=await getApiIFI(id_informe_instruccion);
                    (rptApiIFI==undefined?rptApiIFI=0:rptApiIFI)
                   
                }else{
                    rptApiIFI=0
                }
                //  VALIDACION PARA LAS RESOLUCIONES
                let id_resolucion=this.id_resolucions             
                let rptApiResolucion               
                if(id_resolucion && id_resolucion!=0){
                    rptApiResolucion = await getApiFile(id_resolucion);
                    // alert(rptApiResolucion)
                 
                    (rptApiResolucion==undefined?rptApiResolucion=0:rptApiResolucion)
                  
                }else{
                    rptApiResolucion=0
                }
                this.getFiles2(rptApiResolucion,rptApiPapeleta,rptApiIFI);
            },          
            async mostrarCostadoPdf(){

                await axios.get('http://172.22.0.242:3011/api/consultapapeleta/resolucion-sancion/pdf?ID_RESOLUCION=2571337').then((response)=>{                   
                        // this.data = response.data
                    })
                    .catch(e => {

                    });
                    alert("llegue");
            },
            filesAcumulado(item) {
                window.open(`${baseURL}` + '/reporte/apelacion/remito-files-acumulado/' + this.numero_emision);
            },
        }
    }
</script>

<style>

</style>