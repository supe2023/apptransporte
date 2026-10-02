<template>
  <div class="tree">
    <ul>
      <node-tree :node="treeData"></node-tree>
    </ul>
  </div>
</template>

<script>
import NodeTree from "./NodeTree";
export default {
  props:['treeData'],
  components: {
    NodeTree
  }, 
};
</script>