<template>
  <div>
    <h2>Test Records</h2>
    <input v-model="newName" placeholder="Enter name">
    <button @click="addTest">Add</button>
    <ul>
      <li v-for="item in tests" :key="item.id">{{ item.name }}</li>
    </ul>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      tests: [],
      newName: ''
    }
  },
  mounted() {
    this.fetchTests();
  },
  methods: {
    fetchTests() {
      axios.get('/tests').then(res => {
        this.tests = res.data;
      });
    },
    addTest() {
      axios.post('/tests', { name: this.newName }).then(res => {
        this.tests.push(res.data);
        this.newName = '';
      });
    }
  }
}
</script>