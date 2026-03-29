# Estudo segurança em aplicações web

#### Disclaimer: Projeto criado com intuito de estudo sobre gestão de vulnerabilidades. O ambiente utilizado foi elaborado para ser controlado, qualquer aprendizado usado para fins que prejudiquem terceiros será de responsabilidade do atacante e não deste projeto.

O objetivo deste projeto será simular a solicitação de analise, exploração e correção de algumas vulnerabilidades encontradas numa 
determinada aplicação de uma empresa. A aplicação base será a [DVWA](https://github.com/digininja/DVWA) uma aplicação criada para prática de segurança em aplicações.

## Etapas

- Prepare a VM:
	- Crie uma VM no VirtualBox.
    - Configure a rede para Modo Bridge para que a VM obtenha um IP na sua rede local.
- Instale o ambiente LAMP (Linux, Apache, MySQL, PHP):
  - Atualize o sistema: sudo apt update.
  - Instale o Apache e MySQL: sudo apt install apache2 mysql-server php php-mysqli.
- Baixe e configure o DVWA:
	- Navegue até a pasta web: ``` cd /var/www/html/.```
    - Baixe o DVWA com o git ou wget: ``` sudo git clone https://github.com/digininja/DVWA.git```
    - Renomeie a pasta para facilidade: ``` sudo mv DVWA dvwa```
- Configuração do Banco de Dados e permissões:
  - Acesse ```cd /var/www/html/dvwa/config``` e renomeie o arquivo config.inc.php.dist para config.inc.php.
  - Edite config.inc.php com nano para definir o usuário e senha do banco de dados (padrão é usuário root, senha vazia ou 'password').
  - Dê permissões de leitura/escrita: ``` sudo chmod -R 777 /var/www/html/dvwa/```
- Finalize o Setup:
  - Abra o navegador no VirtualBox e vá para http://localhost/dvwa.
  - Clique no botão "Create / Reset Database" na parte inferior da página. 

- Login Padrão:
```
    Usuário: admin
```
```
    Senha: password 
```

## Áreas de analise solicitadas pela empresa

A empresa solicitou que o foco da analise seja o sistema de upload de arquivos. Com os seguintes objetivos:

- Verificar se apenas imagens podem ser adicionadas
- Verificar se o código possui parâmetros injetaveis

Será preciso evidênciar as falhas através de exploração e prova em formato de exploit. Por fim sugerir um recomendação de correção.

## Configurando o DVWA

- Acesse a url da aplicação http://localhost/dvwa e clique em **DVWA Security**
- Altere a opção **IMPOSSIBLE** para **low** clique em **SUBMIT** e retorne para a página inicial. Esta opção altera o nivel de dificuldade da aplicação isso impacta diretamente na dificuldade de exploração de alguma vulnerabilidade encontrada.

## Analisando upload de arquivos

- Acesse a opção **FILE UPLOAD** por meio dela será possivel adicionar arquivos ao sistema. Ao selecionar um arquivo e clicar em **UPLOAD** veja o resultado na tela.
- Como exemplo carregaremos o arquivo foto1.jpg. Após o carregamento a seguinte resposta aparece na tela ``` Your image was not uploaded. ``` note que a mensagem exibe um caminho ```../../hackable/uploads/[NOME DO ARQUIVO] ``` com a mensagem ```succesfully uploaded! ```
- Para confirmar que a imagem foi carregada você pode digitar no terminal ```http://localhost/dvwa/hackable/uploads/``` e confirmar se o arquivo existe.

Repita o procedimento, porém utilize um arquivo com outro formato .txt, .sh, etc. Observe que a aplicação permite que o arquivo seja carregado. Isso indica que não é realizado nenhum tratamento de formato de arquivo o que pode ser utilizado como vetor de injeção de codigo.

## Analise do código vulneravel

Agora vamos analisar o motivo de ser possível carregar qualquer tipo de arquivo para a aplicação.

- Acesse via terminal ```cat /var/www/html/dvwa/vulnerabilities/upload/source/low.php```
- O retorno será algo com o conteúdo da imagem ![image](images/upload.PNG)
- Observe que na **linha 6 $target_path** recebe o caminho do arquivo que será carregado e adiciona diretamente para ser carregado dentro da função **!move_upload_file na linha 9** sem nenhuma verificação de complemento ou conteúdo.

## Explorando a vulnerabilidade

- Para explorar a vulnerabilidade utilizaremos o arquivo [shell.php](shell.php) desenvolvido apenas para este teste. Após baixa-lo vamos carrega-lo na aplicação como realizado com o teste anterior. 
- Uma vez carregado o arquivo vamos acessá-lo através do caminho ``` http://localhost/dvwa/hackable/uploads/``` .Clique no arquivo **shell.php**.

Pronto! Agora você tem um local para inserir comandos que serão executados dentro do servidor. 

Esta vulnerabilidade explora por meio de injeção entradas de dados não filtradas ao permitir que o cliente adicione qualquer tipo de arquivo desde arquivos legitimos até arquivos modificados para realizar atividades danosas ao servidor ou aplicação. Para corrigir essa falha é recomendado que entradas de usuários sejam analisadas antes de serem salvas e criadas lista de complementos permitidos.

Por fim lembre-se não faça upload dessa aplicação em produção, pois ela colocará seu servidor em risco e analises como a realizada neste projeto precisam ser
solicitadas permissões previamente.


