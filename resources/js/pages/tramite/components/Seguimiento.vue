<template>
    <div>
        <!-- <antecedente-tree-all :numero_emision="numero_emision" v-if="numero_emision"></antecedente-tree-all>  -->
        <seguimiento-tree :numero_emision="numero_emision" v-if="numero_emision"></seguimiento-tree> 
    </div>
</template>

<script>
    import AntecedenteTreeAll from './../components/antecedente/AntecedenteTreeAll.vue';
    import SeguimientoTree from './../components/respuesta/SeguimientoTree.vue';

    export default {
        props: ['numero_emision'],
        components: {
            AntecedenteTreeAll,
            SeguimientoTree
        }
    }
</script>

<style lang="scss" scoped>

</style>