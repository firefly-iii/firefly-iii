export function redirectAfterTransactionLinks(
    oldI,
    oldJ,
) {
    this.links[
        oldI
    ][
        oldJ
    ].stored =
        true;
    let completed = true;
    for (
        let i = 0;
        i <
        this
            .links
            .length;
        i++
    ) {
        if (
            Object.hasOwn(
                this
                    .links,
                i,
            )
        ) {
            for (
                let j = 0;
                j <
                this
                    .links[
                    i
                ]
                    .length;
                j++
            ) {
                if (
                    Object.hasOwn(
                        this
                            .links[
                            i
                        ],
                        j,
                    )
                ) {
                    if (
                        false ===
                        this
                            .links[
                            i
                        ][
                            i
                        ]
                            .stored
                    ) {
                        completed = false;
                    }
                }
            }
        }
    }
    if (
        true ===
        completed
    ) {
        this.formStates.storedLinks =
            completed;
        this.showMessageOrRedirectUser();
        this.notifications.wait.show = false;
    }
}
