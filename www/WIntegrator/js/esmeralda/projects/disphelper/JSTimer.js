class JSTimer {

    constructor(jstimerinterface, interval = 100, args = []) {

        this._jstimerinterface = jstimerinterface;
        this._interval = interval;
        this._args = args;
        this._starttimer = false;
        this._worker = null;
        this._worker = new Worker('WIntegrator/js/esmeralda/projects/disphelper/JSTimerWorker.js');
        this._worker._timer = this;
        this._worker.onmessage = this._workerevent;


    }

    setInterval(interval) {

        this._interval = interval;

    }

    getInterval() {

        return this._interval;


    }

    setArgs(args) {

        this._args = args;

    }

    getArgs() {

        return this._args;
    }
    start() {

        let data;

        data = new Array();
        data[0] = "START";
        data[1] = this._interval;

        this._starttimer = true;
        this._worker.postMessage(JSON.stringify(data));

    }

    stop() {
        let data;

        data = new Array();
        data[0] = "STOP";
        this._starttimer = false;
        this._worker.postMessage(JSON.stringify(data));
    }

    _workerevent() {

        if (this._timer._starttimer == true) {
            this._timer._jstimerinterface.timerevent(this._timer, this._timer._args);
        }
    }

}
