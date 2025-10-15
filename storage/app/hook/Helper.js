class Helper {

    static getBaseURL() {


        switch (process.env.NODE_ENV) {
            case 'development':
                return process.env.MIX_DEVELOPMENT_URL;
                break;
            case 'production':
                return process.env.MIX_PRODUCTION_URL;
                break;
        }
    }
}

export default Helper;