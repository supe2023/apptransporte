<template>
    <li>                
        <span>
            {{ node.remito_inicial.tipo_documento.descripcion }} {{ node.remito_inicial.numero_doc }}-{{ node.remito_inicial.periodo }}-{{ node.remito_inicial.sigla_doc }}
        </span>

        <ul v-if="node && node.children.length>0">
            <node v-for="child in node.children" :node="child" 
                :key="node.children.numero_emision"></node>
        </ul>
    </li>
</template>

<script>
    export default {
        name: "node",
        props: ['node'],
        data() {
            return {
                
            }
        },               
    };
</script>
<style>
    
</style>