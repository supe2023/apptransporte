<template>
    <li>        
        <a  v-if="node && node.remito.tipo_documento.ind_formato=='S'" :href="url+node.remito.numero_emision" target="_blank">            
            {{ node.remito.tipo_documento.descripcion }} {{ node.remito.numero_doc }}-{{ node.remito.periodo }}-{{ node.remito.sigla_doc }}          
        </a>

        <span v-else>
            {{ node.remito.tipo_documento.descripcion }} {{ node.remito.numero_doc }}-{{ node.remito.periodo }}-{{ node.remito.sigla_doc }} 
        </span>

        <ul v-if="node && node.children2.length>0">
            <node v-for="child in node.children2" :node="child" 
                :key="node.children2.numero_emision"></node>
        </ul>
    </li>
</template>

<script>
    export default {
        name: "node",
        props: ['node'],
        data() {
            return {
                url: `${baseURL}` + '/reporte/nulidad/recibidos/'
            }
        },               
    };
</script>
<style>
    
</style>