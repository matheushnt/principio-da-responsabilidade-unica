# Princípio da Responsabilidade Única (SRP)

Princípio da Responsabilidade Única, o S do SOLID, é um dos princípios fundamentais da programação orientada a objetos. Ele afirma que **uma classe deve ter apenas uma razão para mudar, ou seja, ela deve ter apenas uma responsabilidade.**

## Vantagens de seguir o SRP incluem:
- **Maior coesão**: classes com responsabilidades bem definidas são mais fáceis de entender e de manter.
- **Facilidade de teste**: classes com uma única responsabilidade são mais fáceis de testar isoladamente.
- **Redução de acoplamento**: mudanças em uma classe não ou pouco afetam outras classes, tornando o sistema mais robusto e flexível.

## Desvantagens:
- **Aumento do número de classes**: seguir o SRP pode levar a um aumento no número de classes, o que pode tornar o sistema mais complexo.
- **Granularização excessiva**: em alguns casos, a divisão de responsabilidades pode ser exagerada, tornando o código mais difícil de navegar, é necessário usar o bom senso.
- **Sobrecarga de abstração**: a criação de muitas classes pequenas pode levar a uma sobrecarga de abstração, tornando o código mais difícil de entender para desenvolvedores menos experientes.

## Conclusão
O Princípio da Responsabilidade Única é essencial para a criação de sistemas de software bem estruturados e de fácil manutenção. Porém, deve-se ter o cuidado e bom senso ao aplicá-lo, evitando a criação de classes excessivamente pequenas e complexas, espalhando as regras de negócio por todo o sistema. O equilíbrio entre coesão e simplicidade é fundamental para o sucesso na aplicação do SRP.
