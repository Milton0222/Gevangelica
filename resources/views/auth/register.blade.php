<x-guest-layout>
      <main class="login-screen">
        <div class="login-shell">
            <section class="login-intro" aria-labelledby="login-intro-title">
                <a class="login-brand" href="{{ url('/') }}">
                    <img src="/assets/arquivos/logo.png" alt="" class="logo">
                  <!--  <i class="fas fa-church" aria-hidden="true"></i>-->
                    <span>EcclesiaDigital</span>
                </a>

                <div class="login-intro-content">
                    <span class="login-eyebrow">GESTÃO ECLESIAL</span>
                    <h1 id="login-intro-title">A sua comunidade, mais próxima e organizada.</h1>
                    <p>
                        Aceda a uma plataforma criada para simplificar a gestão da igreja,
                        acompanhar os membros e organizar as atividades da comunidade.
                    </p>

                    <div class="login-security">
                        <h2><i class="fas fa-shield-alt" aria-hidden="true"></i> Segurança e boas práticas</h2>
                        <ul>
                            <li>
                                <i class="fas fa-lock" aria-hidden="true"></i>
                                <span>As tentativas de acesso são limitadas para ajudar a proteger a sua conta.</span>
                            </li>
                            <li>
                                <i class="fas fa-user-shield" aria-hidden="true"></i>
                                <span>A autenticação em dois fatores está disponível para reforçar a proteção.</span>
                            </li>
                            <li>
                                <i class="fas fa-key" aria-hidden="true"></i>
                                <span>Use uma palavra-passe única e nunca a partilhe com outras pessoas.</span>
                            </li>
                            <li>
                                <i class="fas fa-sign-out-alt" aria-hidden="true"></i>
                                <span>Termine a sessão quando utilizar um dispositivo partilhado.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <p class="login-brand-footer">Tecnologia ao serviço da comunidade.</p>
            </section>

            <section class="login-form-panel" aria-labelledby="login-title">
                <a class="login-back-link" href="{{ url('/') }}">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i>
                    Página inicial
                </a>

                <div class="login-header">
                    <span class="login-form-eyebrow">ÁREA RESERVADA</span>
                    <h2 id="login-title">Solicitar Acesso</h2>
                    <p>Introduza seus dados no formulario a baixo.</p>
                </div>

                <x-validation-errors class="login-validation-errors mb-4" />
            <form class="login-form" method="POST" action="{{ route('register') }}">
                @csrf
                 <div class="login-group">
                    <label for="email">Nome completo</label>
                    <div class="input-icon-wrapper">
                        <i class="fas fa-envelope"></i>
                        <x-input type="text" id="name" placeholder="Celsio Weza" name="name" :value="old('name')" required autofocus autocomplete="name"/>
                    </div>
                </div>
                <div class="login-group">
                    <label for="email">E-mail ou Utilizador</label>
                    <div class="input-icon-wrapper">
                        <i class="fas fa-envelope"></i>
                        <x-input type="email" id="email" placeholder="exemplo@igreja.com" name="email" :value="old('email')" required autofocus autocomplete="username"/>
                    </div>
                </div>
                  <div class="login-group">
                    <label for="password">Palavra-passe</label>
                    <div class="input-icon-wrapper">
                        <i class="fas fa-lock"></i>
                        <x-input type="password" id="password" name="password" placeholder="••••••••" required/>
                    </div>
                </div>
                <div class="login-group">
                    <label for="password">Comfirmar Palavra-passe</label>
                    <div class="input-icon-wrapper">
                        <i class="fas fa-lock"></i>
                        <x-input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required autocomplete="new-password"/>
                    </div>
                </div>
                <div class="login-helpers">
                    <label id="info"><input type="checkbox"> Lembrar-me</label>
                   
                     <a href="{{route('login')}}">Já tenho uma conta</a>
                </div>
                <button type="submit" class="btn btn-submit-login">Enviar Solicitação</button>
            </form>

        <p class="login-register-link">
                    Ainda não tem acesso?
                    <a href="{{ route('login') }}">Já tenho uma conta</a>
                </p>
            </section>
        </div>
    </main>

        

</x-guest-layout>
<script>
      function verificar(){
               
            if(document.getElementById('password_confirmation').value==document.getElementById('password').value){
                 document.getElementById('info').textContent='Senha validada.';
            }else{
                document.getElementById('info').textContent='Senha invalida.';
            }
      }
      document.getElementById('password_confirmation').addEventListener('input',verificar);
</script>
