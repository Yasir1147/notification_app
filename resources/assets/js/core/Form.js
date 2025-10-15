import Errors from './Errors';

class Form {

    constructor(data) {
        this.originalData = data;

        for(let field in data) {
            this[field] = data[field];
        }
        this.errors = new Errors();
    }
    reset() {
        for (let field in this.originalData) {
            this[field] = '';
        }

        this.errors.clear();
    }
    data() {
        /*let data = Object.assign({}, this);
        delete data.originalData;
        delete data.errors;*/
        let data ={};
        for (let property in this.originalData) {
            data[property] = this[property];
            data.name = this.name;
            data.description = this.description;
        }
        return data;
    }
    post(url) {
        return this.submit('POST', url);
    }
    delete(url) {
        return this.submit('DELETE', url);
    }
    submit(requestType, url) {
        return new Promise((resolve, reject) => {
            axios[requestType](url, this.data())
                .then(response => {
                    this.onSuccess((response.data));
                    resolve(response.data);
                })
                .catch (error => {
                    this.onFailure(error.response.data);
                    reject(error.response.data);
                });
        });
    }
    onSuccess(data) {
        //axios.get('/project-list').then(response => this.projects = response.data);
        //alert(data.message);
        this.reset();
    }
    onFailure(errors) {
        this.errors.record(errors);
    }
}

export default Form;