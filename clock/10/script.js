class Clock extends React.Component {
  constructor() {
    super();
    this.state = {
      time: moment().format('LTS'),
      one: true,
      two: false,
      three: false,
      four: false,
      background: {
        backgroundColor: "#000000".replace(/0/g, function () {return (~~(Math.random() * 16)).toString(16);}) },

      class: '' };

    this.clicked = this.clicked.bind(this);
  }
  componentDidMount() {
    setInterval(() => {
      if (this.state.one == true) {
        this.setState({
          time: moment().format('LTS') });

      } else
      if (this.state.four == true) {
        this.setState({
          time: moment().format('LT') });

      }
    }, 1000);
  }
  clicked() {
    this.setState({
      background: {
        backgroundColor: "#000000".replace(/0/g, function () {return (~~(Math.random() * 16)).toString(16);}) } });


    if (this.state.one == true) {
      this.setState({ class: 'faded' });
      setTimeout(() => {
        this.setState({
          time: moment().format('l'),
          one: false,
          two: true,
          class: '' });

      }, 200);
    } else
    if (this.state.two == true) {
      this.setState({ class: 'faded' });
      setTimeout(() => {
        this.setState({
          time: moment().format('MMMM Do YY'),
          two: false,
          three: true,
          class: '' });

      }, 200);
    } else
    if (this.state.three == true) {
      this.setState({ class: 'faded' });
      setTimeout(() => {
        this.setState({
          time: moment().format('LT'),
          three: false,
          four: true,
          class: '' });

      }, 200);
    } else
    if (this.state.four == true) {
      this.setState({ class: 'faded' });
      setTimeout(() => {
        this.setState({
          time: moment().format('LTS'),
          four: false,
          one: true,
          class: '' });

      }, 200);
    }
  }
  render() {
    return /*#__PURE__*/(
      React.createElement("div", { id: "clock", style: this.state.background, onClick: this.clicked }, /*#__PURE__*/
      React.createElement("h1", { className: this.state.class }, this.state.time)));


  }}


class Instruction extends React.Component {
  render() {
    return /*#__PURE__*/(
      React.createElement("p", { id: "instruction" }, "Click anywhere to change formats"));

  }}


class App extends React.Component {
  render() {
    return /*#__PURE__*/(
      React.createElement("div", null, /*#__PURE__*/
      React.createElement(Instruction, null), /*#__PURE__*/
      React.createElement(Clock, null)));


  }}


ReactDOM.render( /*#__PURE__*/React.createElement(App, null), document.getElementById('app'));