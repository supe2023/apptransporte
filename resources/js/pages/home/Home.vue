<template>
    <div>     
        <p>Bienvenido</p>                                        
    </div>
</template>

<script>    
    import Ls from '../../services/ls'; 
    import { mapActions } from 'vuex';
    export default {
        name: 'Home', 
        mounted() {
            // inicio sesión  ?
            const user = Ls.get("user"); //recupero el usuario
            console.log(user);
            if (user=='undefined') {
                this.submit();
            }
        },
        methods: {
            ...mapActions({
                submit: "auth/fetchMe"
            }),
        }
    }
</script>

<style lang="scss" scoped>

</style>