<template>
    <div>
        <h2 class="text-center">Products List</h2>

        <table class="table">
            <thead>
            <tr>
                <th scope="col">Name</th>
                <th scope="col">Price</th>
                <th scope="col">Icon</th>
                <th scope="col">Unit</th>
                <th scope="col">Placeholder</th>
                <th scope="col">Month Placeholder</th>
                <th scope="col">Title</th>
                <th scope="col">Factor</th>
                <th scope="col">Enable Monthly</th>
                <th scope="col">Action</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="general_donation_head in general_donation_heads" :key="general_donation_head.id">
                <td>{{ general_donation_head.name }}</td>
                <td>{{ general_donation_head.price }}</td>
                <td>{{ general_donation_head.icon }}</td>
                <td>{{ general_donation_head.unit }}</td>
                <td>{{ general_donation_head.placeholder }}</td>
                <td>{{ general_donation_head.month_placeholder }}</td>
                <td>{{ general_donation_head.title }}</td>
                <td>{{ general_donation_head.factor }}</td>
                <td>{{ general_donation_head.enable_monthly }}</td>

                <td>
                    <div class="btn-group" role="group">
                        <router-link :to="{name: 'edit', params: { id: general_donation_head.id }}" class="btn btn-success">Edit</router-link>
                        <button class="btn btn-danger" @click="deleteHead(company.id)">Delete</button>
                    </div>
                </td>
            </tr>
            </tbody>
        </table>
    </div>
</template>
<script>
export default {
    data() {
        return {
            general_donation_heads: []
        }
    },
    created() {
        this.axios
            .get('/api/GeneralDonationProgram/')
            .then(response => {
                this.general_donation_heads = response.data;
            });
    },
    methods: {
        deleteHead(id) {
            this.axios
                .delete(`/api/GeneralDonationProgram/${id}`)
                .then(response => {
                    let i = this.general_donation_heads.map(data => data.id).indexOf(id);
                    this.general_donation_heads.splice(i, 1)
                });
        }
    }
}
</script>
